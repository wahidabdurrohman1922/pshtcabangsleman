<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('photo_disk', 50)
                ->nullable()
                ->after('photo_path');

            $table->string('recommendation_document_disk', 50)
                ->nullable()
                ->after('recommendation_document_path');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'photo_disk',
                'recommendation_document_disk',
            ]);
        });
    }
};