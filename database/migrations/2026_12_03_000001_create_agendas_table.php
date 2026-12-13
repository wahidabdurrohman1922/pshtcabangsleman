<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('poster_path')->nullable();
            $table->string('category', 80);
            $table->date('start_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->text('location');
            $table->string('person_in_charge', 150);
            $table->text('description')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['status', 'start_date']);
        });

        Schema::create('agenda_documentations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->constrained('agendas')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('caption', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_documentations');
        Schema::dropIfExists('agendas');
    }
};
