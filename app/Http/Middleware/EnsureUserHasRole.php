<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Memastikan pengguna memiliki role yang diizinkan.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // Pastikan pengguna sudah login.
        $user = $request->user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // Pastikan akun memiliki role.
        $roleName = $user->role?->name;

        if (!$roleName) {
            abort(403, 'Akun Anda belum memiliki hak akses.');
        }

        // Pastikan role pengguna sesuai dengan route.
        if (!in_array($roleName, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}