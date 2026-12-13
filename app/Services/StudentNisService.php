<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\OrganizationalUnit;
use App\Models\Student;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use DomainException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StudentNisService
{
    /**
     * Membentuk NIS baru.
     * Wajib dipanggil di dalam transaksi database PostgreSQL.
     * Format: URUT-KODE_WILAYAH-TANGGAL_LAHIR-TAHUN_PERIODE.
     */
    public function generate(
        OrganizationalUnit $unit,
        AcademicPeriod $period,
        string|DateTimeInterface $birthDate
    ): string {
        if (DB::transactionLevel() < 1) {
            throw new RuntimeException(
                'Generator NIS harus dijalankan dalam transaksi database.'
            );
        }

        $unitCode = strtoupper(trim((string) $unit->unit_code));

        if ($unitCode === '' || !preg_match('/^[A-Z0-9-]+$/', $unitCode)) {
            throw new DomainException('Kode wilayah organisasi tidak valid.');
        }

        if (!$period->start_date) {
            throw new DomainException(
                'Tanggal mulai periode akademik belum tersedia. NIS tidak dapat diterbitkan.'
            );
        }

        try {
            $birthDateFormatted = CarbonImmutable::parse($birthDate)->format('dmY');
            $periodYear = CarbonImmutable::parse($period->start_date)->format('Y');
        } catch (\Throwable $e) {
            throw new DomainException(
                'Tanggal lahir atau tanggal mulai periode akademik tidak valid.',
                previous: $e
            );
        }

        $lockKey = "simashter-nis:{$unitCode}:{$periodYear}";

        // Transaction-level advisory lock khusus PostgreSQL.
        DB::select(
            'SELECT pg_advisory_xact_lock(hashtextextended(?, 0))',
            [$lockKey]
        );

        // Urutan berlaku per kode wilayah dan tahun periode, bukan tanggal lahir.
        $existingNis = Student::query()
            ->whereNotNull('nis')
            ->where('nis', 'like', '%-' . $unitCode . '-%-' . $periodYear)
            ->pluck('nis');

        $pattern = '/^(\d+)-'
            . preg_quote($unitCode, '/')
            . '-\d{8}-'
            . preg_quote($periodYear, '/')
            . '$/';

        $lastSequence = 0;

        foreach ($existingNis as $existing) {
            if (preg_match($pattern, (string) $existing, $matches)) {
                $lastSequence = max($lastSequence, (int) $matches[1]);
            }
        }

        $sequenceFormatted = str_pad(
            (string) ($lastSequence + 1),
            4,
            '0',
            STR_PAD_LEFT
        );

        $nis = implode('-', [
            $sequenceFormatted,
            $unitCode,
            $birthDateFormatted,
            $periodYear,
        ]);

        if (strlen($nis) > 40) {
            throw new DomainException(
                'NIS melebihi batas 40 karakter. Periksa kode wilayah.'
            );
        }

        return $nis;
    }

    /**
     * Menerbitkan NIS untuk siswa lama yang belum memilikinya.
     * NIS yang sudah ada tidak pernah diganti.
     */
    public function ensureForStudent(Student $student): Student
    {
        return DB::transaction(function () use ($student) {
            $record = Student::query()
                ->with(['organizationalUnit', 'academicPeriod'])
                ->lockForUpdate()
                ->findOrFail($student->getKey());

            if (!empty($record->nis)) {
                return $record;
            }

            if (
                !$record->organizationalUnit ||
                !$record->academicPeriod ||
                !$record->birth_date
            ) {
                throw new DomainException(
                    'Data wilayah, periode akademik, atau tanggal lahir belum lengkap. NIS tidak dapat diterbitkan.'
                );
            }

            if (!$record->academicPeriod->start_date) {
                throw new DomainException(
                    'Tanggal mulai periode akademik belum tersedia. NIS tidak dapat diterbitkan.'
                );
            }

            $nis = $this->generate(
                $record->organizationalUnit,
                $record->academicPeriod,
                $record->birth_date
            );

            $record->forceFill(['nis' => $nis])->save();

            return $record->refresh();
        }, 3);
    }
}
