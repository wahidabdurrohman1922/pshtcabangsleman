<?php

namespace App\Http\Middleware;

use App\Http\Controllers\MaintenanceController;
use App\Models\SystemSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class EnsureMaintenanceMode
{
    /**
     * Jika maintenance aktif, arahkan pengunjung ke layar maintenance.
     * Admin Cabang tetap bisa login dan membuka dashboard untuk mematikan mode.
     * Admin Ranting dan pengguna biasa tetap terkena maintenance.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Endpoint maintenance dan health-check harus tetap dapat dipanggil.
        if (
            $request->is('maintenance') ||
            $request->is('up') ||
            $request->is('maintenance/donation-intent')
        ) {
            return $next($request);
        }

        try {
            $enabled = (bool) SystemSetting::getValue(
                'maintenance_enabled',
                false
            );
        } catch (Throwable $exception) {
            // Fail-open: gangguan baca tabel settings tidak boleh mengunci
            // seluruh aplikasi dan tidak boleh membuat admin kehilangan akses.
            report($exception);
            return $next($request);
        }

        if (!$enabled) {
            return $next($request);
        }

        // Hanya Admin Cabang yang boleh melewati maintenance untuk mengelola sistem.
        $user = $request->user();
        $roleName = strtolower((string) (
            $user?->role?->name ?? ''
        ));

        if ($user && $roleName === 'admin_cabang') {
            return $next($request);
        }

        // Jangan mengalihkan request AJAX/API menjadi HTML maintenance.
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'SIMASHTER sedang dalam pemeliharaan.',
                'maintenance' => true,
            ], 503);
        }

        return app(MaintenanceController::class)->show();
    }
}
