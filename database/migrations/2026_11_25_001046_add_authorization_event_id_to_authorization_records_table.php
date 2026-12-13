
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('authorization_records', function (Blueprint $table) {
            $table->foreignId('authorization_event_id')
                ->nullable()
                ->constrained('authorization_events')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('authorization_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('authorization_event_id');
        });
    }
};
