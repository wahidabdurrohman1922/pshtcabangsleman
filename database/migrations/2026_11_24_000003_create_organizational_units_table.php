
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizational_units', function (Blueprint $table) {
            $table->id();

            // Identitas organisasi
            $table->string('unit_code', 30)->unique();
            $table->string('unit_name', 150);

            // Jenis organisasi: RANTING atau KOMISARIAT
            $table->string('unit_type', 20);

            // Informasi pengurus
            $table->string('chairperson', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            // Informasi organisasi
            $table->string('logo_path')->nullable();
            $table->text('address')->nullable();

            // Status organisasi
            $table->string('status', 20)->default('active');

            $table->timestampsTz();

            $table->index(['unit_type', 'status']);
        });

        // Validasi jenis organisasi di PostgreSQL
        DB::statement("
            ALTER TABLE organizational_units
            ADD CONSTRAINT organizational_units_type_check
            CHECK (unit_type IN ('RANTING', 'KOMISARIAT'))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('organizational_units');
    }
};