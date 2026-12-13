
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('authorization_events', function (Blueprint $table) {
            $table->id();

            // Identitas acara
            $table->string('event_name', 180);
            $table->unsignedSmallInteger('hijri_year');
            $table->unsignedSmallInteger('target_authorization_year');

            // Jadwal ditentukan manual setelah keputusan Sesepuh PSHT Sleman
            $table->date('event_date')->nullable();
            $table->string('event_time', 50)->nullable();
            $table->string('location', 255)->nullable();

            // Status acara
            $table->string('status', 30)
                ->default('pending')
                ->index();

            // Informasi keputusan dan catatan
            $table->string('decision_reference', 255)->nullable();
            $table->text('notes')->nullable();

            // Admin yang mengelola acara
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestampsTz();

            $table->index([
                'hijri_year',
                'target_authorization_year'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('authorization_events');
    }
};
