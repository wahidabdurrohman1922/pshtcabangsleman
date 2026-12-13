<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('promotion_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->restrictOnDelete();
            $table->foreignId('from_level_id')->constrained('levels')->restrictOnDelete();
            $table->foreignId('to_level_id')->constrained('levels')->restrictOnDelete();
            $table->string('status', 30)->default('submitted')->index();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('submitted_at')->useCurrent();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('verified_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('approved_at')->nullable();
            $table->text('verification_note')->nullable();
            $table->text('approval_note')->nullable();
            $table->timestampsTz();
            $table->index(['academic_period_id', 'status']);
        });
    }

    public function down(): void { Schema::dropIfExists('promotion_requests'); }
};
