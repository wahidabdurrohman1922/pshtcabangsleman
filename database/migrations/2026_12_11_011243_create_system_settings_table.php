<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            // Pengelompokan konfigurasi
            $table->string('group', 60)->index();

            // Identitas unik setiap konfigurasi
            $table->string('key', 120)->unique();

            // Nilai konfigurasi
            $table->text('value')->nullable();

            // Tipe data konfigurasi
            $table->string('type', 20)->default('string');

            // Penanda konfigurasi sensitif
            $table->boolean('is_sensitive')->default(false);

            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
