<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses login seluruh pengguna SIMASHTER.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Periksa username dan password.
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Hanya akun aktif yang boleh masuk.
        if ($user->status !== 'active') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'username' => 'Akun belum aktif atau belum disetujui administrator.',
            ])->onlyInput('username');
        }

        // Pastikan akun memiliki Role.
        if (!$user->role) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'username' => 'Role akun belum dikonfigurasi. Hubungi Admin Cabang.',
            ])->onlyInput('username');
        }

        // Arahkan pengguna berdasarkan Role.
     
        return match ($user->role->name) {
            'admin_cabang' => redirect()->route('dashboard.admin-cabang.index'),
            'admin_ranting' => redirect()->route('dashboard.admin-ranting.index'),
            'admin_rayon' => redirect()->route('dashboard.admin-rayon.index'),
            'siswa' => redirect()->route('dashboard.siswa.index'),

            default => $this->rejectUnknownRole($request),
        };
    }

    /**
     * Menolak role yang tidak dikenal.
     */
    private function rejectUnknownRole(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'username' => 'Role akun tidak dikenali. Hubungi Admin Cabang.',
        ]);
    }


    /**
     * Logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with(
            'success',
            'Anda berhasil keluar dari SIMASHTER.'
        );
    }
}
