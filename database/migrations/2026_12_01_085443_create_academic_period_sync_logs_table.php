
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_period_sync_logs', function (Blueprint $table) {
            $table->id();

            // Periode akademik yang diproses
            $table->foreignId('academic_period_id')
                ->nullable()
                ->constrained('academic_periods')
                ->nullOnDelete();

            // Status proses sinkronisasi
            $table->string('status', 20);

            // Waktu proses
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            // Keterangan hasil proses
            $table->text('message')->nullable();

            // Detail error jika gagal
            $table->longText('error_details')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_period_sync_logs');
    }
};
