<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SystemSettingController extends Controller
{
    /**
     * Menampilkan halaman Konfigurasi Website.
     *
     * Akses dibatasi melalui route Admin Cabang.
     */
    public function index()
    {
        $identity = [
            'site_name' => SystemSetting::getValue(
                'site_name',
                'SIMASHTER'
            ),
            'site_description' => SystemSetting::getValue(
                'site_description',
                'Sistem Informasi Manajemen SH Terate'
            ),
            'organization_name' => SystemSetting::getValue(
                'organization_name',
                'PSHT Cabang Sleman'
            ),
            'copyright_text' => SystemSetting::getValue(
                'copyright_text',
                'SIMASHTER'
            ),
        ];

        $appearance = [
            'theme' => SystemSetting::getValue(
                'theme',
                'light'
            ),
            'primary_color' => SystemSetting::getValue(
                'primary_color',
                '#2563EB'
            ),
        ];

        $regional = [
            'timezone' => SystemSetting::getValue(
                'timezone',
                config('app.timezone', 'Asia/Jakarta')
            ),
            'date_format' => SystemSetting::getValue(
                'date_format',
                'd/m/Y'
            ),
            'language' => SystemSetting::getValue(
                'language',
                'id'
            ),
        ];

        // Mengambil lokasi logo dari database.
        $logoPath = SystemSetting::getValue('site_logo_path');

        // Memastikan file logo benar-benar tersedia.
        $logoUrl = $logoPath
            && Storage::disk('public')->exists($logoPath)
                ? Storage::disk('public')->url($logoPath)
                : null;

        return view('dashboard.pengaturan.website', [
            'identity' => $identity,
            'appearance' => $appearance,
            'regional' => $regional,
            'logoUrl' => $logoUrl,
        ]);
    }

    /**
     * Memperbarui identitas website.
     */
    public function updateIdentity(Request $request)
    {
        $validated = $request->validate([
            'site_name' => [
                'required',
                'string',
                'max:100',
            ],
            'site_description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'organization_name' => [
                'required',
                'string',
                'max:150',
            ],
            'copyright_text' => [
                'nullable',
                'string',
                'max:180',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated as $key => $value) {
                SystemSetting::setValue(
                    'identity',
                    $key,
                    $value ?? ''
                );
            }
        });

        return back()->with(
            'success',
            'Identitas website berhasil diperbarui.'
        );
    }

    /**
     * Memperbarui preferensi tampilan website.
     */
    public function updateAppearance(Request $request)
    {
        $validated = $request->validate([
            'theme' => [
                'required',
                Rule::in(['light', 'dark']),
            ],
            'primary_color' => [
                'required',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            SystemSetting::setValue(
                'appearance',
                'theme',
                $validated['theme']
            );

            SystemSetting::setValue(
                'appearance',
                'primary_color',
                strtoupper($validated['primary_color'])
            );
        });

        return back()->with(
            'success',
            'Preferensi tampilan berhasil disimpan.'
        );
    }

    /**
     * Memperbarui pengaturan regional.
     */
    public function updateRegional(Request $request)
    {
        $validated = $request->validate([
            'timezone' => [
                'required',
                'timezone',
            ],
            'date_format' => [
                'required',
                Rule::in([
                    'd/m/Y',
                    'd-m-Y',
                    'Y-m-d',
                    'd M Y',
                    'd F Y',
                ]),
            ],
            'language' => [
                'required',
                Rule::in(['id', 'en']),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            SystemSetting::setValue(
                'regional',
                'timezone',
                $validated['timezone']
            );

            SystemSetting::setValue(
                'regional',
                'date_format',
                $validated['date_format']
            );

            SystemSetting::setValue(
                'regional',
                'language',
                $validated['language']
            );
        });

        return back()->with(
            'success',
            'Pengaturan regional berhasil disimpan.'
        );
    }

    /**
     * Mengunggah atau mengganti logo website.
     */
    public function updateLogo(Request $request)
    {
        $validated = $request->validate([
            'site_logo' => [
                'required',
                'file',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:2048',
            ],
        ], [
            'site_logo.required' => 'Silakan pilih file logo.',
            'site_logo.image' => 'File harus berupa gambar.',
            'site_logo.mimes' => 'Format logo harus PNG, JPG, JPEG, atau WEBP.',
            'site_logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $disk = Storage::disk('public');

        $oldPath = SystemSetting::getValue('site_logo_path');

        // Simpan file baru terlebih dahulu.
        $newPath = $validated['site_logo']->store(
            'website',
            'public'
        );

        if (!$newPath) {
            return back()->withErrors([
                'site_logo' => 'Logo gagal disimpan. Silakan coba kembali.',
            ]);
        }

        try {
            DB::transaction(function () use ($newPath) {
                SystemSetting::setValue(
                    'identity',
                    'site_logo_path',
                    $newPath
                );
            });
        } catch (\Throwable $exception) {
            // Hapus file baru jika database gagal diperbarui.
            $disk->delete($newPath);

            throw $exception;
        }

        // Hapus logo lama setelah database berhasil diperbarui.
        if (
            $oldPath &&
            $oldPath !== $newPath &&
            str_starts_with($oldPath, 'website/') &&
            $disk->exists($oldPath)
        ) {
            $disk->delete($oldPath);
        }

        return back()->with(
            'success',
            'Logo website berhasil diperbarui.'
        );
    }

    /**
     * Menghapus logo khusus dan menggunakan logo bawaan.
     */
    public function deleteLogo()
    {
        $disk = Storage::disk('public');

        $oldPath = SystemSetting::getValue('site_logo_path');

        DB::transaction(function () {
            SystemSetting::setValue(
                'identity',
                'site_logo_path',
                ''
            );
        });

        // Hanya hapus file di folder website milik fitur ini.
        if (
            $oldPath &&
            str_starts_with($oldPath, 'website/') &&
            $disk->exists($oldPath)
        ) {
            $disk->delete($oldPath);
        }

        return back()->with(
            'success',
            'Logo khusus berhasil dihapus. Logo bawaan akan digunakan.'
        );
    }
}
