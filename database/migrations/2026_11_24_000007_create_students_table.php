<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('organizational_unit_id')->constrained('organizational_units')->restrictOnDelete();
            $table->foreignId('rayon_id')->nullable()->constrained('rayons')->restrictOnDelete();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->restrictOnDelete();
            $table->foreignId('current_level_id')->nullable()->constrained('levels')->restrictOnDelete();

            $table->string('nis', 40)->nullable()->unique();
            $table->string('nik', 32)->nullable()->index();
            $table->string('full_name', 180);
            $table->string('gender', 10);
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date');
            $table->string('religion', 40)->nullable();
            $table->string('education', 100)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('village', 100);
            $table->string('district', 100);
            $table->string('regency', 100);
            $table->string('province', 100);
            $table->string('photo_path')->nullable();
            $table->string('recommendation_document_path')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->timestampTz('profile_completed_at')->nullable();

            $table->timestampsTz();

            $table->index([
                'organizational_unit_id',
                'rayon_id',
                'status'
            ]);

            $table->index([
                'academic_period_id',
                'current_level_id'
            ]);
        });

        DB::statement("
            ALTER TABLE students
            ADD CONSTRAINT students_gender_check
            CHECK (gender IN ('MALE', 'FEMALE'))
        ");

        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION simashter_check_student_unit_rayon()
            RETURNS trigger AS $$
            DECLARE
                parent_type varchar(20);
                rayon_parent_id bigint;
            BEGIN
                SELECT unit_type INTO parent_type
                FROM organizational_units
                WHERE id = NEW.organizational_unit_id;

                IF parent_type IS NULL THEN
                    RAISE EXCEPTION 'Unit organisasi tidak ditemukan.';

                ELSIF parent_type = 'RANTING' THEN
                    IF NEW.rayon_id IS NULL THEN
                        RAISE EXCEPTION 'Siswa dari Ranting wajib memilih Rayon.';
                    END IF;

                    SELECT organizational_unit_id INTO rayon_parent_id
                    FROM rayons
                    WHERE id = NEW.rayon_id;

                    IF rayon_parent_id IS DISTINCT FROM NEW.organizational_unit_id THEN
                        RAISE EXCEPTION 'Rayon siswa harus berada di bawah Ranting yang dipilih.';
                    END IF;

                ELSIF parent_type = 'KOMISARIAT' AND NEW.rayon_id IS NOT NULL THEN
                    RAISE EXCEPTION 'Siswa Komisariat tidak boleh memiliki Rayon.';
                END IF;

                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;

            CREATE TRIGGER trg_simashter_student_unit_rayon
            BEFORE INSERT OR UPDATE OF organizational_unit_id, rayon_id
            ON students
            FOR EACH ROW
            EXECUTE FUNCTION simashter_check_student_unit_rayon();
        SQL);
    }

    public function down(): void
    {
        DB::unprepared(
            'DROP TRIGGER IF EXISTS trg_simashter_student_unit_rayon ON students'
        );

        DB::unprepared(
            'DROP FUNCTION IF EXISTS simashter_check_student_unit_rayon()'
        );

        Schema::dropIfExists('students');
    }
};
