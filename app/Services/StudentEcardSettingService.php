<?php

namespace App\Services;

use App\Models\StudentEcardSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentEcardSettingService
{
    /**
     * Menyimpan desain E-Kartu baru atau memperbarui desain.
     *
     * Jika $activate bernilai true, desain lain akan dinonaktifkan
     * dalam transaksi yang sama.
     */
    public function save(
        array $data,
        User $actor,
        ?StudentEcardSetting $setting = null,
        bool $activate = true
    ): StudentEcardSetting {
        $this->ensureAuthorized($actor);

        $allowedFields = [
            'design_name',
            'primary_color',
            'secondary_color',
            'background_path',
            'logo_path',
            'card_orientation',
            'custom_config',
        ];

        $data = array_intersect_key(
            $data,
            array_flip($allowedFields)
        );

        $this->validateData($data);

        return DB::transaction(function () use (
            $data,
            $actor,
            $setting,
            $activate
        ) {
            // Kunci baris konfigurasi agar pergantian desain aktif
            // dilakukan secara konsisten.
            StudentEcardSetting::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            if ($setting) {
                $currentSetting = StudentEcardSetting::query()
                    ->whereKey($setting->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();
            } else {
                $currentSetting = new StudentEcardSetting();
            }

            $currentSetting->forceFill($data);

            $currentSetting->forceFill([
                'updated_by' => $actor->getKey(),
                'is_active' => $activate,
            ]);

            if ($activate) {
                // Pastikan hanya satu desain yang aktif.
                StudentEcardSetting::query()
                    ->where('is_active', true)
                    ->when(
                        $currentSetting->exists,
                        fn ($query) => $query->where(
                            'id',
                            '!=',
                            $currentSetting->getKey()
                        )
                    )
                    ->update([
                        'is_active' => false,
                        'updated_at' => now(),
                    ]);
            }

            $currentSetting->save();

            return $currentSetting->refresh();
        }, 3);
    }

    /**
     * Mengaktifkan desain yang sudah tersimpan.
     */
    public function activate(
        StudentEcardSetting $setting,
        User $actor
    ): StudentEcardSetting {
        $this->ensureAuthorized($actor);

        return DB::transaction(function () use ($setting, $actor) {
            StudentEcardSetting::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            $currentSetting = StudentEcardSetting::query()
                ->whereKey($setting->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            StudentEcardSetting::query()
                ->where('is_active', true)
                ->where('id', '!=', $currentSetting->getKey())
                ->update([
                    'is_active' => false,
                    'updated_at' => now(),
                ]);

            $currentSetting->forceFill([
                'is_active' => true,
                'updated_by' => $actor->getKey(),
            ])->save();

            return $currentSetting->refresh();
        }, 3);
    }

    /**
     * Menonaktifkan desain.
     *
     * Operasi ini tidak otomatis mengaktifkan desain lain.
     */
    public function deactivate(
        StudentEcardSetting $setting,
        User $actor
    ): StudentEcardSetting {
        $this->ensureAuthorized($actor);

        return DB::transaction(function () use ($setting, $actor) {
            $currentSetting = StudentEcardSetting::query()
                ->whereKey($setting->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $currentSetting->forceFill([
                'is_active' => false,
                'updated_by' => $actor->getKey(),
            ])->save();

            return $currentSetting->refresh();
        }, 3);
    }

    /**
     * Mengambil desain yang sedang aktif.
     */
    public function getActive(): ?StudentEcardSetting
    {
        return StudentEcardSetting::query()
            ->where('is_active', true)
            ->latest('updated_at')
            ->first();
    }

    /**
     * Validasi dasar konfigurasi desain.
     */
    private function validateData(array $data): void
    {
        if (
            isset($data['design_name'])
            && (
                ! is_string($data['design_name'])
                || mb_strlen($data['design_name']) > 150
            )
        ) {
            throw ValidationException::withMessages([
                'design_name' => 'Nama desain maksimal 150 karakter.',
            ]);
        }

        foreach (['primary_color', 'secondary_color'] as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            if (
                ! is_string($data[$field])
                || ! preg_match('/\A#[0-9a-fA-F]{6}\z/', $data[$field])
            ) {
                throw ValidationException::withMessages([
                    $field => 'Format warna harus hexadecimal, contoh #123456.',
                ]);
            }
        }

        if (
            isset($data['card_orientation'])
            && ! in_array(
                $data['card_orientation'],
                ['portrait', 'landscape'],
                true
            )
        ) {
            throw ValidationException::withMessages([
                'card_orientation' => 'Orientasi kartu harus portrait atau landscape.',
            ]);
        }

        foreach (['background_path', 'logo_path'] as $field) {
            if (
                array_key_exists($field, $data)
                && $data[$field] !== null
                && (
                    ! is_string($data[$field])
                    || mb_strlen($data[$field]) > 255
                )
            ) {
                throw ValidationException::withMessages([
                    $field => 'Path file tidak valid atau terlalu panjang.',
                ]);
            }
        }

        if (
            array_key_exists('custom_config', $data)
            && $data['custom_config'] !== null
            && ! is_array($data['custom_config'])
        ) {
            throw ValidationException::withMessages([
                'custom_config' => 'Konfigurasi tambahan harus berupa array.',
            ]);
        }
    }

    /**
     * Pengaturan desain hanya dapat dikelola Admin Cabang.
     */
    private function ensureAuthorized(User $actor): void
    {
        if (! $actor->isAdminCabang()) {
            throw ValidationException::withMessages([
                'authorization' => 'Hanya Admin Cabang yang dapat mengelola desain E-Kartu.',
            ]);
        }
    }
}