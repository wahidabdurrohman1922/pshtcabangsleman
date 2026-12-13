<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\AcademicPeriodSyncLog;
use Illuminate\Contracts\View\View;

class AcademicPeriodController extends Controller
{
    /**
     * Menampilkan periode aktif, riwayat periode,
     * dan monitoring sinkronisasi akademik.
     */
    public function index(): View
    {
        // Mengambil periode akademik yang sedang aktif
        $activePeriod = AcademicPeriod::query()
            ->where('is_active', true)
            ->first();

        // Mengambil riwayat seluruh periode akademik
        $periods = AcademicPeriod::query()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(10);

        // Mengambil satu log sinkronisasi paling terakhir
        $latestSyncLog = AcademicPeriodSyncLog::query()
            ->with('academicPeriod')
            ->orderByDesc('started_at')
            ->orderByDesc('id')
            ->first();

        // Mengambil 10 riwayat sinkronisasi terakhir
        $syncLogs = AcademicPeriodSyncLog::query()
            ->with('academicPeriod')
            ->orderByDesc('started_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('admin.academic-periods.index', compact(
            'activePeriod',
            'periods',
            'latestSyncLog',
            'syncLogs'
        ));
    }
}
