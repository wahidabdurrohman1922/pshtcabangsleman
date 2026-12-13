<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_ecard_tokens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->char('token_hash', 64)->unique();

            $table->foreignId('issued_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestampTz('issued_at');
            $table->timestampTz('revoked_at')->nullable();

            $table->timestampsTz();

            $table->index(['student_id', 'revoked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_ecard_tokens');
    }
};