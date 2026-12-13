<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login dan membuat CAPTCHA.
     */
    public function showLogin()
    {
        $firstNumber = random_int(2, 9);
        $secondNumber = random_int(1, 9);

        session([
            'login_captcha_answer' => $firstNumber + $secondNumber,
        ]);

        return view('auth.login', [
            'captchaQuestion' => "{$firstNumber} + {$secondNumber}",
        ]);
    }

    /**
     * Memeriksa username untuk kebutuhan validasi form login.
     */
    public function checkUsername(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100'],
        ]);

        $exists = User::query()
            ->where('username', $validated['username'])
            ->where('status', 'active')
            ->whereHas('role', function ($query) {
                $query->whereIn('name', [
                    'admin_cabang',
                    'admin_ranting',
                ]);
            })
            ->exists();

        return response()->json([
            'valid' => $exists,
            'message' => $exists
                ? 'Username valid.'
                : 'Username tidak ditemukan atau tidak memiliki akses.',
        ]);
    }

    /**
     * Memproses autentikasi satu pintu SIMASHTER.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:255'],
            'captcha_answer' => ['required', 'integer'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'captcha_answer.required' => 'Jawaban verifikasi wajib diisi.',
            'captcha_answer.integer' => 'Jawaban verifikasi harus berupa angka.',
        ]);

        // Validasi CAPTCHA di sisi server.
        $correctAnswer = session('login_captcha_answer');

        if (
            $correctAnswer === null ||
            (int) $validated['captcha_answer'] !== (int) $correctAnswer
        ) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Jawaban verifikasi salah. Silakan coba kembali.',
                ])
                ->withInput([
                    'username' => $validated['username'],
                ]);
        }

        // CAPTCHA hanya dapat digunakan satu kali.
        session()->forget('login_captcha_answer');

        // Autentikasi username, password, dan status akun.
        $authenticated = Auth::attempt([
            'username' => $validated['username'],
            'password' => $validated['password'],
            'status' => 'active',
        ]);

        if (!$authenticated) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Username atau password salah, atau akun tidak aktif.',
                ])
                ->withInput([
                    'username' => $validated['username'],
                ]);
        }

        // Regenerasi session untuk mencegah session fixation.
        $request->session()->regenerate();

        $user = Auth::user();
        $roleName = $user->role?->name;

        // Hanya dua role yang boleh menggunakan SIMASHTER.
        if (!in_array($roleName, [
            'admin_cabang',
            'admin_ranting',
        ], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Akun Anda tidak memiliki hak akses SIMASHTER.',
                ]);
        }

        // Admin Ranting wajib memiliki relasi penugasan wilayah.
        if (
            $roleName === 'admin_ranting' &&
            !$user->unitAssignment()->exists()
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Akun Admin Ranting belum memiliki penugasan wilayah. Hubungi Admin Cabang.',
                ]);
        }

        // Catat waktu login terakhir jika kolom tersedia di tabel users.
        if ($user->isFillable('last_login_at')) {
            $user->forceFill([
                'last_login_at' => now(),
            ])->save();
        }

        // Redirect otomatis berdasarkan role.
        $destination = match ($roleName) {
            'admin_cabang' => route('dashboard.admin-cabang.index'),
            'admin_ranting' => route('dashboard.admin-ranting.index'),
        };

        return redirect($destination)->with(
            'login_success',
            'Selamat datang di SIMASHTER.'
        );
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil keluar dari SIMASHTER.');
    }
}