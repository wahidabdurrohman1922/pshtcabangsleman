<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AcademicPeriodService;
use Throwable;

class SyncAcademicPeriod extends Command
{
    protected $signature = 'academic-period:sync';

    protected $description =
        'Menyinkronkan periode akademik berdasarkan kalender Hijriah Umm al-Qura';

    public function handle(
        AcademicPeriodService $service
    ): int {
        try {
            $period = $service->synchronizeCurrentPeriod();

            $this->info(
                'Periode akademik berhasil disinkronkan.'
            );

            $this->table(
                ['Informasi', 'Nilai'],
                [
                    ['Periode', $period->period_name],
                    ['Tahun Hijriah Awal', $period->hijri_year_start],
                    ['Tahun Hijriah Akhir', $period->hijri_year_end],
                    ['Tanggal Mulai', $period->start_date->format('d-m-Y')],
                    ['Tanggal Akhir', $period->end_date->format('d-m-Y')],
                    ['Status', $period->is_active ? 'Aktif' : 'Tidak Aktif'],
                ]
            );

            return self::SUCCESS;

        } catch (Throwable $e) {
            report($e);

            $this->error(
                'Gagal menyinkronkan periode: ' . $e->getMessage()
            );

            return self::FAILURE;
        }
    }
}
