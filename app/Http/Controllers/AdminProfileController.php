<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AdminProfileController extends Controller
{
    private function authorizeProfile(Request $request): void
    {
        abort_unless(
            $request->user()?->hasRole(['admin_cabang', 'admin_ranting']),
            403,
            'Anda tidak memiliki akses ke halaman profil administrator.'
        );
    }

    public function edit(Request $request): View
    {
        $this->authorizeProfile($request);

        $user = $request->user()->load([
            'role',
            'unitAssignment.organizationalUnit',
            'unitAssignment.rayon.organizationalUnit',
        ]);

        $assignment = $user->unitAssignment;
        $unitName = 'PSHT Cabang Sleman';

        if ($user->isAdminRanting()) {
            $unitName = $assignment?->organizationalUnit?->unit_name
                ?? $assignment?->rayon?->organizationalUnit?->unit_name
                ?? 'Penugasan wilayah belum tersedia';
        }

        $rayonName = $user->isAdminRanting()
            ? $assignment?->rayon?->rayon_name
            : null;

        $roleLabel = $user->role?->display_name
            ?? $user->role?->name
            ?? 'Administrator';

        $profilePhoto = $user->photo_path
            ? Storage::disk('public')->url($user->photo_path)
            : null;

        return view('dashboard.profile.index', compact(
            'user', 'unitName', 'rayonName', 'roleLabel', 'profilePhoto'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorizeProfile($request);
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'display_name' => ['nullable', 'string', 'max:150'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'display_name.max' => 'Nama tampilan maksimal 150 karakter.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
        ]);

        // Hanya data pribadi yang dapat diubah. Username, role, status,
        // dan penugasan wilayah tidak pernah diterima dari request.
        try {
            $user->forceFill([
                'name' => $validated['name'],
                'display_name' => $validated['display_name'] ?: null,
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?: null,
            ])->save();
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput($request->only('name', 'display_name', 'email', 'phone'))
                ->with('error', 'Profil gagal disimpan. Terjadi kesalahan pada server. Silakan coba kembali.');
        }

        return back()->with('success', 'Data profil berhasil disimpan.');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $this->authorizeProfile($request);

        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Pilih foto yang akan diunggah.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();
        $oldPath = $user->photo_path;
        try {
            $newPath = $validated['photo']->store('profiles/' . $user->id, 'public');

            if (!$newPath) {
                return back()->with('error', 'Foto gagal diunggah. Penyimpanan file tidak berhasil.');
            }

            $user->forceFill(['photo_path' => $newPath])->save();

            if ($oldPath && $oldPath !== $newPath) {
                Storage::disk('public')->delete($oldPath);
            }
        } catch (Throwable $exception) {
            report($exception);

            if (isset($newPath) && $newPath) {
                Storage::disk('public')->delete($newPath);
            }

            return back()->with('error', 'Foto profil gagal diperbarui. Silakan periksa koneksi dan penyimpanan, lalu coba kembali.');
        }

        return back()->with('success', 'Foto profil berhasil diunggah dan diperbarui.');
    }

    public function deletePhoto(Request $request): RedirectResponse
    {
        $this->authorizeProfile($request);

        $user = $request->user();
        $oldPath = $user->photo_path;

        try {
            if ($oldPath) {
                $user->forceFill(['photo_path' => null])->save();
                Storage::disk('public')->delete($oldPath);
            }
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Foto profil gagal dihapus. Silakan coba kembali.');
        }

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }
}
