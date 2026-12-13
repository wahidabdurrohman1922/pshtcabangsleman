<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\Level;
use App\Models\Student;
use Carbon\CarbonImmutable;

class StudentAgeEligibilityService
{
    public function evaluateForWhiteBelt(
        Student $student,
        ?AcademicPeriod $period = null
    ): array {
        $period ??= AcademicPeriod::query()
            ->where('is_active', true)
            ->first();

        if (!$period) {
            return $this->incomplete('Tidak ditemukan periode akademik aktif.');
        }

        if (!$period->age_cutoff_date) {
            return $this->incomplete('Tanggal batas evaluasi usia belum ditentukan.');
        }

        if (!$student->birth_date) {
            return $this->incomplete('Tanggal lahir siswa belum tersedia.');
        }

        $gender = strtoupper(trim((string) $student->gender));

        $minimumAge = match ($gender) {
            'MALE' => 16,
            'FEMALE' => 15,
            default => null,
        };

        if (!$minimumAge) {
            return $this->incomplete('Jenis kelamin siswa tidak valid atau belum tersedia.');
        }

        $birthDate = CarbonImmutable::parse($student->birth_date)->startOfDay();
        $cutoffDate = CarbonImmutable::parse($period->age_cutoff_date)->startOfDay();

        if ($birthDate->greaterThan($cutoffDate)) {
            return $this->incomplete('Tanggal lahir siswa melewati tanggal evaluasi usia.');
        }

        $age = $birthDate->diff($cutoffDate);

        $ageYears = $age->y;
        $ageMonths = $age->m;
        $ageDays = $age->d;

        $whiteLevel = Level::query()
            ->where('is_active', true)
            ->whereRaw('LOWER(TRIM(level_name)) = ?', ['putih'])
            ->first();

        if (!$whiteLevel) {
            return $this->incomplete('Data tingkatan Putih tidak ditemukan atau tidak aktif.');
        }

        $requiredDate = $birthDate->addYearsNoOverflow($minimumAge);

        $baseResult = [
            'student_id' => $student->id,
            'student_name' => $student->full_name,
            'target_level_id' => $whiteLevel->id,
            'target_level_name' => $whiteLevel->level_name,
            'academic_period_id' => $period->id,
            'academic_period_name' => $period->period_name,
            'birth_date' => $birthDate->toDateString(),
            'age_cutoff_date' => $cutoffDate->toDateString(),
            'gender' => $gender,
            'minimum_age' => $minimumAge,
            'age_years' => $ageYears,
            'age_months' => $ageMonths,
            'age_days' => $ageDays,
            'required_date' => $requiredDate->toDateString(),
            'is_eligible' => false,
            'requires_special_review' => false,
            'requires_admin_approval' => false,
        ];

        if ($cutoffDate->greaterThanOrEqualTo($requiredDate)) {
            return array_merge($baseResult, [
                'status' => 'eligible',
                'status_label' => 'Memenuhi Syarat',
                'message' => 'Usia siswa telah memenuhi batas minimum Sabuk Putih.',
                'is_eligible' => true,
                'shortfall_months' => 0,
                'shortfall_days' => 0,
            ]);
        }

        $sixMonthDeadline = $cutoffDate->addMonthsNoOverflow(6);
        $shortfall = $cutoffDate->diff($requiredDate);

        $shortfallMonths = ($shortfall->y * 12) + $shortfall->m;
        $shortfallDays = $shortfall->d;

        if ($requiredDate->greaterThan($sixMonthDeadline)) {
            return array_merge($baseResult, [
                'status' => 'needs_review',
                'status_label' => 'Perlu Pertimbangan Admin Cabang',
                'message' => 'Usia siswa belum memenuhi syarat minimum. Kekurangan usia lebih dari enam bulan sehingga dapat dipertimbangkan oleh Admin Cabang.',
                'requires_special_review' => true,
                'requires_admin_approval' => true,
                'shortfall_months' => $shortfallMonths,
                'shortfall_days' => $shortfallDays,
                'shortfall_description' => $shortfallMonths . ' bulan ' . $shortfallDays . ' hari',
                'decision' => 'Menunggu keputusan Admin Cabang.',
            ]);
        }

        return array_merge($baseResult, [
            'status' => 'not_eligible',
            'status_label' => 'Belum Memenuhi Syarat',
            'message' => 'Usia siswa belum memenuhi syarat minimum. Kekurangan usia enam bulan atau kurang dan tidak mendapatkan dispensasi.',
            'shortfall_months' => $shortfallMonths,
            'shortfall_days' => $shortfallDays,
            'shortfall_description' => $shortfallMonths . ' bulan ' . $shortfallDays . ' hari',
        ]);
    }

    private function incomplete(string $message): array
    {
        return [
            'status' => 'incomplete',
            'status_label' => 'Data Belum Lengkap',
            'message' => $message,
            'is_eligible' => false,
            'requires_special_review' => false,
            'requires_admin_approval' => false,
        ];
    }
}
