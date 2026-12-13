<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('authorization_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->restrictOnDelete();
            $table->date('authorization_date')->nullable();
            $table->string('status', 25)->default('planned')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestampsTz();
            // At most one authorization record per student in one academic period.
            $table->unique(['student_id', 'academic_period_id'], 'authorization_student_period_unique');
        });
    }

    public function down(): void { Schema::dropIfExists('authorization_records'); }
};
