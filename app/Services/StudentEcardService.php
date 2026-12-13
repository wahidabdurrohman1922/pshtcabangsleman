<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentEcardToken;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentEcardService
{
    /**
     * Menerbitkan token QR baru untuk siswa.
     *
     * Token mentah hanya dikembalikan satu kali kepada pemanggil.
     * Database hanya menyimpan SHA-256 hash.
     *
     * @return array{
     *     token: string,
     *     token_record: StudentEcardToken
     * }
     */
    public function issueToken(
        Student $student,
        User $issuer
    ): array {
        $this->ensureAuthorized($issuer);

        return DB::transaction(function () use ($student, $issuer) {
            // Kunci baris siswa agar penerbitan token bersamaan
            // tidak menghasilkan beberapa token aktif.
            $lockedStudent = Student::query()
                ->whereKey($student->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Cabut semua token aktif sebelumnya.
            $lockedStudent->ecardTokens()
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                    'updated_at' => now(),
                ]);

            // Token acak 64 karakter hexadecimal.
            $plainToken = bin2hex(random_bytes(32));

            $tokenRecord = $lockedStudent->ecardTokens()->create([
                'token_hash' => hash('sha256', $plainToken),
                'issued_by' => $issuer->getKey(),
                'issued_at' => now(),
                'revoked_at' => null,
            ]);

            return [
                'token' => $plainToken,
                'token_record' => $tokenRecord,
            ];
        }, 3);
    }

    /**
     * Memvalidasi token QR dan mengembalikan record token aktif.
     *
     * Jangan mengembalikan token mentah atau token_hash ke frontend.
     */
    public function validateToken(string $plainToken): StudentEcardToken
    {
        $plainToken = trim($plainToken);

        if (
            $plainToken === ''
            || ! preg_match('/\A[a-f0-9]{64}\z/i', $plainToken)
        ) {
            throw ValidationException::withMessages([
                'token' => 'QR E-Kartu tidak valid.',
            ]);
        }

        $tokenHash = hash('sha256', $plainToken);

        $tokenRecord = StudentEcardToken::query()
            ->with([
                'student.organizationalUnit',
                'student.currentLevel',
                'student.academicPeriod',
            ])
            ->where('token_hash', $tokenHash)
            ->whereNull('revoked_at')
            ->first();

        if (! $tokenRecord || ! $tokenRecord->student) {
            throw ValidationException::withMessages([
                'token' => 'QR E-Kartu tidak valid, sudah dicabut, atau tidak ditemukan.',
            ]);
        }

        return $tokenRecord;
    }

    /**
     * Mencabut token tertentu.
     */
    public function revokeToken(
        StudentEcardToken $tokenRecord,
        User $actor
    ): StudentEcardToken {
        $this->ensureAuthorized($actor);

        return DB::transaction(function () use ($tokenRecord) {
            $lockedToken = StudentEcardToken::query()
                ->whereKey($tokenRecord->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedToken->revoked_at === null) {
                $lockedToken->forceFill([
                    'revoked_at' => now(),
                ])->save();
            }

            return $lockedToken->refresh();
        }, 3);
    }

    /**
     * Mencabut seluruh token aktif milik seorang siswa.
     */
    public function revokeAllTokens(
        Student $student,
        User $actor
    ): int {
        $this->ensureAuthorized($actor);

        return DB::transaction(function () use ($student) {
            $lockedStudent = Student::query()
                ->whereKey($student->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            return $lockedStudent->ecardTokens()
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                    'updated_at' => now(),
                ]);
        }, 3);
    }

    /**
     * Pemeriksaan role penerbit/pencabut token.
     *
     * Penerbitan token hanya untuk Admin Cabang.
     * Admin Ranting tidak diberi kewenangan mengelola token
     * pada Service ini sampai aturan wilayahnya diverifikasi.
     */
    private function ensureAuthorized(User $actor): void
    {
        if (! $actor->isAdminCabang()) {
            throw ValidationException::withMessages([
                'authorization' => 'Hanya Admin Cabang yang dapat mengelola token E-Kartu.',
            ]);
        }
    }
}
