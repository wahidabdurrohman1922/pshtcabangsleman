<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MaintenanceController extends Controller
{
    /** Menampilkan halaman maintenance publik dengan QRIS resmi bila tersedia. */
    public function show()
    {
        // QRIS statis resmi diletakkan di public/images/qris.png.
        // Tidak membuat QR sendiri dan tidak melakukan verifikasi pembayaran.
        $qrisPath = public_path('images/qris.png');
        $qrisAvailable = is_file($qrisPath);

        return response()
            ->view('maintenance.index', [
                'message' => SystemSetting::getValue(
                    'maintenance_message',
                    'SIMASHTER sedang menjalani pemeliharaan terjadwal.'
                ),
                'endsAt' => SystemSetting::getValue('maintenance_ends_at'),
                'isEnabled' => (bool) SystemSetting::getValue('maintenance_enabled', false),
                'qrisAvailable' => $qrisAvailable,
                'qrisUrl' => $qrisAvailable ? asset('images/qris.png') : null,
            ], 503)
            ->header('Retry-After', '1800');
    }

    /** Memproses perubahan status maintenance khusus Admin Cabang. */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'maintenance_enabled' => ['required', 'boolean'],
            'maintenance_message' => ['required', 'string', 'max:500'],
            'maintenance_ends_at' => ['nullable', 'date'],
        ]);

        SystemSetting::setValue('maintenance', 'maintenance_enabled', (bool) $validated['maintenance_enabled'], 'boolean');
        SystemSetting::setValue('maintenance', 'maintenance_message', $validated['maintenance_message']);
        SystemSetting::setValue('maintenance', 'maintenance_ends_at', $validated['maintenance_ends_at'] ?? '');

        Log::notice('SIMASHTER maintenance setting updated', [
            'enabled' => (bool) $validated['maintenance_enabled'],
            'updated_by' => $request->user()?->id,
        ]);

        return back()->with('success', $validated['maintenance_enabled']
            ? 'Mode maintenance berhasil diaktifkan. Pengunjung akan melihat halaman pemeliharaan.'
            : 'Mode maintenance berhasil dinonaktifkan. Website kembali dapat diakses.');
    }

    /** Mencatat niat dukungan saja; bukan bukti transfer atau status pembayaran lunas. */
    public function donationIntent(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:10000', 'max:10000000'],
            'message' => ['nullable', 'string', 'max:180'],
        ]);

        Log::info('SIMASHTER programmer coffee donation intent', [
            'amount' => (int) $validated['amount'],
            'message' => $validated['message'] ?? null,
            'ip_hash' => hash('sha256', (string) $request->ip()),
            'created_at' => now()->toIso8601String(),
            'payment_status' => 'unverified_intent',
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Niat dukungan tercatat. Pembayaran QRIS tidak diverifikasi otomatis oleh SIMASHTER.',
        ]);
    }
}
