<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attendance_session_id')
                ->constrained('attendance_sessions')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('scanned_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestampTz('attended_at');

            $table->string('status', 20)
                ->default('present')
                ->index();

            $table->text('notes')->nullable();

            $table->timestampsTz();

            $table->unique(
                ['attendance_session_id', 'student_id'],
                'attendance_session_student_unique'
            );

            $table->index(['student_id', 'attended_at']);
            $table->index(['scanned_by', 'attended_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
