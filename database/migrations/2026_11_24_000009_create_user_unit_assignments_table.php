<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_unit_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('organizational_unit_id')->nullable()->constrained('organizational_units')->restrictOnDelete();
            $table->foreignId('rayon_id')->nullable()->constrained('rayons')->restrictOnDelete();
            $table->timestampsTz();
            $table->index(['organizational_unit_id', 'rayon_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('user_unit_assignments'); }
};
