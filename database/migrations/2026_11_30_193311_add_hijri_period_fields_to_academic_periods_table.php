<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_periods', function (Blueprint $table) {
            $table->unsignedSmallInteger('hijri_year_start')->nullable();

            $table->unsignedSmallInteger('hijri_year_end')->nullable();

            $table->date('predicted_start_date')->nullable();

            $table->date('predicted_end_date')->nullable();

            $table->boolean('official_date_confirmed')
                ->default(false);

            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('academic_periods', function (Blueprint $table) {
            $table->dropForeign(['confirmed_by']);

            $table->dropColumn([
                'hijri_year_start',
                'hijri_year_end',
                'predicted_start_date',
                'predicted_end_date',
                'official_date_confirmed',
                'confirmed_by',
            ]);
        });
    }
};
