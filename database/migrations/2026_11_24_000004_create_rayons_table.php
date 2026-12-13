
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rayons', function (Blueprint $table) {
            $table->id();

            // Setiap Rayon wajib berada di bawah satu Ranting
            $table->foreignId('organizational_unit_id')
                ->constrained('organizational_units')
                ->restrictOnDelete();

            // Identitas Rayon
            $table->string('rayon_code', 30)->unique();
            $table->string('rayon_name', 150);

            // Informasi pengurus
            $table->string('chairperson', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            // Informasi Rayon
            $table->string('logo_path')->nullable();
            $table->text('address')->nullable();

            // Status Rayon
            $table->string('status', 20)->default('active');

            $table->timestampsTz();

            $table->index(['organizational_unit_id', 'status']);
        });

        /*
         * TRIGGER 1:
         * Mencegah pembuatan atau pemindahan Rayon
         * ke organisasi bertipe KOMISARIAT.
         */
        DB::unprepared("
            CREATE OR REPLACE FUNCTION prevent_rayon_for_komisariat()
            RETURNS TRIGGER AS $$
            DECLARE
                parent_type VARCHAR(20);
            BEGIN
                SELECT unit_type
                INTO parent_type
                FROM organizational_units
                WHERE id = NEW.organizational_unit_id
                FOR KEY SHARE;

                IF parent_type IS NULL THEN
                    RAISE EXCEPTION
                    'Organisasi induk tidak ditemukan.';
                END IF;

                IF parent_type <> 'RANTING' THEN
                    RAISE EXCEPTION
                    'Rayon hanya boleh dimiliki oleh RANTING. KOMISARIAT tidak boleh memiliki Rayon.';
                END IF;

                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;
        ");

        DB::unprepared("
            CREATE TRIGGER check_rayon_parent_type
            BEFORE INSERT OR UPDATE OF organizational_unit_id
            ON rayons
            FOR EACH ROW
            EXECUTE FUNCTION prevent_rayon_for_komisariat();
        ");

        /*
         * TRIGGER 2:
         * Mencegah RANTING diubah menjadi KOMISARIAT
         * apabila masih mempunyai Rayon.
         */
        DB::unprepared("
            CREATE OR REPLACE FUNCTION prevent_komisariat_with_existing_rayons()
            RETURNS TRIGGER AS $$
            BEGIN
                IF NEW.unit_type = 'KOMISARIAT'
                   AND OLD.unit_type <> 'KOMISARIAT'
                   AND EXISTS (
                       SELECT 1
                       FROM rayons
                       WHERE organizational_unit_id = OLD.id
                   )
                THEN
                    RAISE EXCEPTION
                    'Organisasi tidak dapat diubah menjadi KOMISARIAT karena masih mempunyai Rayon.';
                END IF;

                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;
        ");

        DB::unprepared("
            CREATE TRIGGER check_organizational_unit_type_change
            BEFORE UPDATE OF unit_type
            ON organizational_units
            FOR EACH ROW
            EXECUTE FUNCTION prevent_komisariat_with_existing_rayons();
        ");
    }

    public function down(): void
    {
        // Hapus trigger
        DB::unprepared("
            DROP TRIGGER IF EXISTS check_organizational_unit_type_change
            ON organizational_units;
        ");

        DB::unprepared("
            DROP TRIGGER IF EXISTS check_rayon_parent_type
            ON rayons;
        ");

        // Hapus function
        DB::unprepared("
            DROP FUNCTION IF EXISTS prevent_komisariat_with_existing_rayons();
        ");

        DB::unprepared("
            DROP FUNCTION IF EXISTS prevent_rayon_for_komisariat();
        ");

        // Hapus tabel
        Schema::dropIfExists('rayons');
    }
};