<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function __construct(
        protected StudentEcardService $ecardService
    ) {
    }

    /**
     * Membuka sesi absensi untuk sebuah agenda.
     */
    public function openSession(
        int $agendaId,
        User $actor,
        ?string $sessionName = null
    ): AttendanceSession {
        $this->ensureAttendanceRole($actor);

        return DB::transaction(function () use (
            $agendaId,
            $actor,
            $sessionName
        ) {
            // Pastikan agenda tersedia.
            $agenda = \App\Models\Agenda::query()
                ->whereKey($agendaId)
                ->lockForUpdate()
                ->firstOrFail();

            // Agenda adalah agenda Cabang; Admin Ranting boleh mengelola sesi,
            // tetapi akun tetap harus memiliki penugasan wilayah yang valid.
            $this->ensureSessionAccess(
                new AttendanceSession(['agenda_id' => $agenda->id]),
                $actor
            );

            // Cegah lebih dari satu sesi terbuka untuk agenda yang sama.
            $existingOpenSession = AttendanceSession::query()
                ->where('agenda_id', $agenda->id)
                ->where('status', 'open')
                ->lockForUpdate()
                ->first();

            if ($existingOpenSession) {
                throw ValidationException::withMessages([
                    'agenda' => 'Agenda ini masih memiliki sesi absensi yang terbuka.',
                ]);
            }

            return AttendanceSession::query()->create([
                'agenda_id' => $agenda->id,
                'session_name' => $sessionName,
                'status' => 'open',
                'opened_by' => $actor->getKey(),
                'opened_at' => now(),
                'closed_by' => null,
                'closed_at' => null,
            ]);
        }, 3);
    }

    /**
     * Menutup sesi absensi.
     */
    public function closeSession(
        AttendanceSession $session,
        User $actor
    ): AttendanceSession {
        $this->ensureAttendanceRole($actor);

        return DB::transaction(function () use ($session, $actor) {
            $lockedSession = AttendanceSession::query()
                ->whereKey($session->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureSessionAccess($lockedSession, $actor);

            if ($lockedSession->status !== 'open') {
                throw ValidationException::withMessages([
                    'session' => 'Sesi absensi tidak sedang terbuka.',
                ]);
            }

            $lockedSession->forceFill([
                'status' => 'closed',
                'closed_by' => $actor->getKey(),
                'closed_at' => now(),
            ])->save();

            return $lockedSession->refresh();
        }, 3);
    }

    /**
     * Mencatat kehadiran berdasarkan token QR E-Kartu.
     *
     * @return array{
     *     record: AttendanceRecord,
     *     already_attended: bool
     * }
     */
    public function recordAttendanceByToken(
        AttendanceSession $session,
        string $plainToken,
        User $actor
    ): array {
        $this->ensureAttendanceRole($actor);

        // Validasi token sebelum mencatat absensi.
        $tokenRecord = $this->ecardService->validateToken($plainToken);

        $student = $tokenRecord->student;

        return $this->recordAttendance(
            $session,
            $student,
            $actor
        );
    }

    /**
     * Mencatat kehadiran siswa.
     *
     * Method ini juga dapat dipakai untuk pengujian internal.
     * Untuk scan QR dari aplikasi, gunakan recordAttendanceByToken().
     *
     * @return array{
     *     record: AttendanceRecord,
     *     already_attended: bool
     * }
     */
    public function recordAttendance(
        AttendanceSession $session,
        Student $student,
        User $actor,
        ?string $notes = null
    ): array {
        $this->ensureAttendanceRole($actor);

        try {
            return DB::transaction(function () use (
                $session,
                $student,
                $actor,
                $notes
            ) {
                $lockedSession = AttendanceSession::query()
                    ->whereKey($session->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->ensureSessionAccess($lockedSession, $actor);

                $lockedStudent = Student::query()
                    ->whereKey($student->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->ensureStudentAccess($lockedStudent, $actor);

                if ($lockedSession->status !== 'open') {
                    throw ValidationException::withMessages([
                        'session' => 'Sesi absensi sudah ditutup atau tidak aktif.',
                    ]);
                }

                // Cegah absensi ganda.
                $existingRecord = AttendanceRecord::query()
                    ->where('attendance_session_id', $lockedSession->id)
                    ->where('student_id', $lockedStudent->id)
                    ->first();

                if ($existingRecord) {
                    return [
                        'record' => $existingRecord,
                        'already_attended' => true,
                    ];
                }

                $record = AttendanceRecord::query()->create([
                    'attendance_session_id' => $lockedSession->id,
                    'student_id' => $lockedStudent->id,
                    'scanned_by' => $actor->getKey(),
                    'attended_at' => now(),
                    'status' => 'present',
                    'notes' => $notes,
                ]);

                return [
                    'record' => $record,
                    'already_attended' => false,
                ];
            }, 3);
        } catch (QueryException $exception) {
            // PostgreSQL unique violation: SQLSTATE 23505.
            // Tangani kemungkinan scan bersamaan.
            if ($exception->getCode() === '23505') {
                $existingRecord = AttendanceRecord::query()
                    ->where('attendance_session_id', $session->getKey())
                    ->where('student_id', $student->getKey())
                    ->first();

                if ($existingRecord) {
                    return [
                        'record' => $existingRecord,
                        'already_attended' => true,
                    ];
                }
            }

            throw $exception;
        }
    }

    /**
     * Memastikan role pengguna dapat mengelola absensi.
     */
    private function ensureAttendanceRole(User $actor): void
    {
        if (
            ! $actor->isAdminCabang()
            && ! $actor->isAdminRanting()
        ) {
            throw ValidationException::withMessages([
                'authorization' => 'Anda tidak memiliki akses untuk mengelola absensi.',
            ]);
        }
    }

    /**
     * Memastikan agenda/sesi berada dalam wilayah akses pengguna.
     */
    private function ensureSessionAccess(
        AttendanceSession $session,
        User $actor
    ): void {
        // Agenda merupakan agenda tingkat Cabang, sehingga tidak ada
        // pembatasan wilayah agenda untuk Admin Ranting.
        if ($actor->isAdminCabang()) {
            return;
        }

        // Admin Ranting tetap wajib memiliki penugasan wilayah yang valid.
        $this->getAdminRantingScope($actor);
    }

    /**
     * Memastikan siswa berada dalam cakupan penugasan Admin Ranting.
     */
    private function ensureStudentAccess(
        Student $student,
        User $actor
    ): void {
        if ($actor->isAdminCabang()) {
            return;
        }

        $scope = $this->getAdminRantingScope($actor);

        // Jika penugasan menunjuk Rayon, akses hanya untuk Rayon tersebut.
        if ($scope['rayon_id'] !== null) {
            if (
                (string) $student->rayon_id !== (string) $scope['rayon_id']
                || (string) $student->organizational_unit_id !== (string) $scope['organizational_unit_id']
            ) {
                throw ValidationException::withMessages([
                    'authorization' => 'Anda tidak memiliki akses ke siswa di luar Rayon tugas Anda.',
                ]);
            }

            return;
        }

        // Jika penugasan hanya menunjuk unit, akses seluruh siswa dalam unit itu.
        if (
            $scope['organizational_unit_id'] === null
            || (string) $student->organizational_unit_id !== (string) $scope['organizational_unit_id']
        ) {
            throw ValidationException::withMessages([
                'authorization' => 'Anda tidak memiliki akses ke siswa di luar wilayah tugas Anda.',
            ]);
        }
    }

    /**
     * Mengambil dan memvalidasi cakupan wilayah Admin Ranting.
     *
     * Mendukung dua bentuk penugasan:
     * - Unit saja: organizational_unit_id terisi, rayon_id kosong.
     * - Rayon: rayon_id terisi, dengan unit induk yang diverifikasi.
     *
     * Jika kedua ID terisi, Rayon harus benar-benar berada di unit tersebut.
     *
     * @return array{organizational_unit_id: int|null, rayon_id: int|null}
     */
    private function getAdminRantingScope(User $actor): array
    {
        $assignment = $actor->unitAssignment()
            ->with('rayon')
            ->first();

        if (! $assignment) {
            throw ValidationException::withMessages([
                'authorization' => 'Akun Admin Ranting belum memiliki penugasan wilayah.',
            ]);
        }

        $assignedUnitId = $assignment->organizational_unit_id
            ? (int) $assignment->organizational_unit_id
            : null;

        $assignedRayonId = $assignment->rayon_id
            ? (int) $assignment->rayon_id
            : null;

        if ($assignedRayonId !== null) {
            $rayon = $assignment->rayon;

            if (! $rayon) {
                throw ValidationException::withMessages([
                    'authorization' => 'Rayon pada penugasan Admin Ranting tidak ditemukan.',
                ]);
            }

            $rayonUnitId = (int) $rayon->organizational_unit_id;

            if (
                $assignedUnitId !== null
                && $assignedUnitId !== $rayonUnitId
            ) {
                throw ValidationException::withMessages([
                    'authorization' => 'Rayon tidak sesuai dengan unit organisasi pada penugasan.',
                ]);
            }

            return [
                'organizational_unit_id' => $rayonUnitId,
                'rayon_id' => $assignedRayonId,
            ];
        }

        if ($assignedUnitId === null) {
            throw ValidationException::withMessages([
                'authorization' => 'Penugasan Admin Ranting belum memiliki unit atau Rayon yang valid.',
            ]);
        }

        return [
            'organizational_unit_id' => $assignedUnitId,
            'rayon_id' => null,
        ];
    }
}