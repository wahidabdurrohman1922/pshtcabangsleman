<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\AcademicPeriodSyncLog;
use Illuminate\Support\Facades\DB;
use Throwable;

class AcademicPeriodService
{
    public function __construct(
        protected HijriCalendarService $hijriCalendar
    ) {}

    public function synchronizeCurrentPeriod(): AcademicPeriod
    {
        // Catat waktu mulai sinkronisasi
        $startedAt = now();

        // Buat log sebelum proses dimulai
        $log = AcademicPeriodSyncLog::create([
            'status' => 'running',
            'started_at' => $startedAt,
            'message' => 'Sinkronisasi periode akademik sedang berjalan.',
        ]);

        try {
            $hijriYear = $this->hijriCalendar->hijriYear(now());

            $startDate = $this->hijriCalendar
                ->firstMuharramDate($hijriYear);

            $endDate = $this->hijriCalendar
                ->firstMuharramDate($hijriYear + 1);

            $periodName = date('Y', strtotime($startDate))
                . '/'
                . date('Y', strtotime($endDate));

            // Proses sinkronisasi periode
            $period = DB::transaction(function () use (
                $hijriYear,
                $startDate,
                $endDate,
                $periodName
            ) {
                $period = AcademicPeriod::where(
                    'period_name',
                    $periodName
                )->lockForUpdate()->first();

                if (!$period) {
                    $period = AcademicPeriod::create([
                        'period_name' => $periodName,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'age_cutoff_date' => $endDate,
                        'hijri_year_start' => $hijriYear,
                        'hijri_year_end' => $hijriYear + 1,
                        'predicted_start_date' => $startDate,
                        'predicted_end_date' => $endDate,
                        'official_date_confirmed' => false,
                        'is_active' => false,
                        'notes' => 'Dibuat otomatis berdasarkan '
                            . 'kalender Islamic Umm al-Qura.',
                    ]);
                }

                // Nonaktifkan periode sebelumnya
                AcademicPeriod::where('id', '!=', $period->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);

                // Aktifkan periode saat ini
                $period->update([
                    'is_active' => true,
                ]);

                return $period->fresh();
            });

            // Catat keberhasilan
            $log->update([
                'academic_period_id' => $period->id,
                'status' => 'success',
                'finished_at' => now(),
                'message' => 'Sinkronisasi berhasil. Periode '
                    . $period->period_name
                    . ' berhasil disinkronkan.',
                'error_details' => null,
            ]);

            return $period;

        } catch (Throwable $e) {
            // Catat kegagalan
            $log->update([
                'status' => 'failed',
                'finished_at' => now(),
                'message' => 'Sinkronisasi periode akademik gagal.',
                'error_details' => get_class($e)
                    . ': '
                    . $e->getMessage(),
            ]);

            // Lempar kembali agar Artisan Command mengetahui kegagalan
            throw $e;
        }
    }
}
