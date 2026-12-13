<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_ecard_settings', function (Blueprint $table) {
            $table->id();

            $table->string('design_name', 150)
                ->default('Desain Utama');

            $table->string('primary_color', 20)
                ->default('#123456');

            $table->string('secondary_color', 20)
                ->default('#D4AF37');

            $table->string('background_path')->nullable();
            $table->string('logo_path')->nullable();

            $table->string('card_orientation', 20)
                ->default('landscape');

            $table->jsonb('custom_config')->nullable();

            $table->boolean('is_active')->default(false);

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestampsTz();

            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_ecard_settings');
    }
};