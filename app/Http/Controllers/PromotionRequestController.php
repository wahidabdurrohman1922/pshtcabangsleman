<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\AuditLog;
use App\Models\Level;
use App\Models\PromotionRequest;
use App\Models\Rayon;
use App\Models\Student;
use App\Models\StudentLevelHistory;
use App\Services\StudentAgeEligibilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PromotionRequestController extends Controller
{
    /**
     * Mengambil dan memvalidasi penugasan Admin Ranting.
     *
     * Admin dapat ditugaskan berdasarkan:
     * - Ranting saja.
     * - Rayon saja.
     * - Ranting dan Rayon sekaligus.
     */
    private function getRantingAssignment($user)
    {
        $assignment = $user->unitAssignment;

        abort_unless(
            $assignment
            && ($assignment->organizational_unit_id || $assignment->rayon_id),
            403,
            'Akun Admin Ranting belum memiliki penugasan wilayah.'
        );

        if ($assignment->rayon_id) {
            $rayon = Rayon::find($assignment->rayon_id);

            abort_unless(
                $rayon,
                403,
                'Rayon yang ditugaskan tidak ditemukan.'
            );

            if ($assignment->organizational_unit_id) {
                abort_unless(
                    (int) $rayon->organizational_unit_id
                        === (int) $assignment->organizational_unit_id,
                    403,
                    'Penugasan Rayon tidak sesuai dengan Ranting.'
                );
            }
        }

        return $assignment;
    }

    /**
     * Membatasi query siswa berdasarkan penugasan Admin Ranting.
     */
    private function applyRantingStudentScope($query, $assignment): void
    {
        if ($assignment->organizational_unit_id) {
            $query->where(
                'organizational_unit_id',
                $assignment->organizational_unit_id
            );
        }

        if ($assignment->rayon_id) {
            $query->where(
                'rayon_id',
                $assignment->rayon_id
            );
        }
    }

    /**
     * Menampilkan daftar pengajuan kenaikan tingkat.
     *
     * Admin Cabang: seluruh wilayah.
     * Admin Ranting: hanya wilayah penugasannya.
     */
    public function index()
    {
        $user = auth()->user();
        $role = $user->role?->name;

        abort_unless(
            in_array($role, ['admin_cabang', 'admin_ranting'], true),
            403
        );

        $query = PromotionRequest::with([
            'student.organizationalUnit',
            'student.rayon',
            'fromLevel',
            'toLevel',
            'submitter',
            'approver',
        ]);

        if ($role === 'admin_ranting') {
            $assignment = $this->getRantingAssignment($user);

            $query->whereHas('student', function ($studentQuery) use ($assignment) {
                $this->applyRantingStudentScope(
                    $studentQuery,
                    $assignment
                );
            });
        }

        $requests = $query
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view(
            'dashboard.promotion-requests.index',
            compact('requests')
        );
    }

    /**
     * Admin Ranting mengajukan kenaikan Hijau ke Putih.
     */
    public function store(
        Request $request,
        StudentAgeEligibilityService $eligibilityService
    ) {
        $user = auth()->user();

        abort_unless(
            $user->role?->name === 'admin_ranting',
            403,
            'Hanya Admin Ranting yang dapat mengajukan kenaikan tingkat.'
        );

        $assignment = $this->getRantingAssignment($user);

        $validated = $request->validate([
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
            ],
        ]);

        // Ambil siswa hanya jika berada di wilayah penugasan.
        $studentQuery = Student::with('currentLevel')
            ->whereKey($validated['student_id']);

        $this->applyRantingStudentScope(
            $studentQuery,
            $assignment
        );

        $student = $studentQuery->firstOrFail();

        if ($student->status !== 'active') {
            throw ValidationException::withMessages([
                'student_id' => 'Siswa belum berstatus aktif.',
            ]);
        }

        // Pastikan tingkat asal Hijau dan tingkat tujuan Putih.
        $greenLevel = Level::where('sort_order', 3)
            ->where('is_active', true)
            ->first();

        $whiteLevel = Level::where('sort_order', 4)
            ->where('is_active', true)
            ->first();

        if (!$greenLevel || !$whiteLevel) {
            throw ValidationException::withMessages([
                'student_id' => 'Data tingkat Hijau atau Putih belum tersedia.',
            ]);
        }

        if ((int) $student->current_level_id !== (int) $greenLevel->id) {
            throw ValidationException::withMessages([
                'student_id' => 'Pengajuan hanya berlaku bagi siswa tingkat Hijau.',
            ]);
        }

        $period = AcademicPeriod::where('is_active', true)->first();

        if (!$period) {
            throw ValidationException::withMessages([
                'student_id' => 'Tidak ditemukan periode akademik aktif.',
            ]);
        }

        // Evaluasi kelayakan usia.
        $eligibility = $eligibilityService->evaluateForWhiteBelt(
            $student,
            $period
        );

        if (!in_array(
            $eligibility['status'],
            ['eligible', 'needs_review'],
            true
        )) {
            throw ValidationException::withMessages([
                'student_id' => $eligibility['message'],
            ]);
        }

        // Cegah pengajuan ganda yang masih menunggu keputusan.
        $alreadySubmitted = PromotionRequest::where(
            'student_id',
            $student->id
        )
            ->where('status', 'submitted')
            ->exists();

        if ($alreadySubmitted) {
            throw ValidationException::withMessages([
                'student_id' => 'Siswa masih memiliki pengajuan yang menunggu keputusan Admin Cabang.',
            ]);
        }

        DB::transaction(function () use (
            $student,
            $period,
            $greenLevel,
            $whiteLevel,
            $user,
            $eligibility
        ) {
            $promotion = PromotionRequest::create([
                'student_id' => $student->id,
                'academic_period_id' => $period->id,
                'from_level_id' => $greenLevel->id,
                'to_level_id' => $whiteLevel->id,
                'status' => 'submitted',
                'submitted_by' => $user->id,
                'submitted_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'promotion.submitted',
                'target_type' => PromotionRequest::class,
                'target_id' => $promotion->id,
                'changes' => [
                    'student_id' => $student->id,
                    'student_name' => $student->full_name,
                    'from_level' => $greenLevel->level_name,
                    'to_level' => $whiteLevel->level_name,
                    'eligibility_status' => $eligibility['status'],
                    'age_cutoff_date' => $eligibility['age_cutoff_date'] ?? null,
                    'shortfall_description' => $eligibility['shortfall_description'] ?? null,
                ],
                'ip_address' => request()->ip(),
                'outcome' => 'success',
                'created_at' => now(),
            ]);
        });

        $message = $eligibility['status'] === 'needs_review'
            ? 'Pengajuan berhasil dikirim. Pengajuan memerlukan pertimbangan khusus Admin Cabang karena usia belum memenuhi batas minimum.'
            : 'Pengajuan kenaikan tingkat berhasil dikirim kepada Admin Cabang.';

        return redirect()
            ->back()
            ->with('success', $message);
    }

    /**
     * Admin Cabang menyetujui pengajuan.
     */
    public function approve(
        Request $request,
        PromotionRequest $promotionRequest,
        StudentAgeEligibilityService $eligibilityService
    ) {
        $user = auth()->user();

        abort_unless(
            $user->role?->name === 'admin_cabang',
            403,
            'Hanya Admin Cabang yang dapat menyetujui pengajuan.'
        );

        $validated = $request->validate([
            'approval_note' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        DB::transaction(function () use (
            $promotionRequest,
            $user,
            $validated,
            $eligibilityService
        ) {
            $promotion = PromotionRequest::whereKey($promotionRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($promotion->status !== 'submitted') {
                throw ValidationException::withMessages([
                    'promotion' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $student = Student::whereKey($promotion->student_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $student->current_level_id !== (int) $promotion->from_level_id) {
                throw ValidationException::withMessages([
                    'promotion' => 'Tingkat siswa sudah berubah. Pengajuan tidak dapat disetujui.',
                ]);
            }

            // Evaluasi ulang berdasarkan periode pengajuan.
            $period = AcademicPeriod::findOrFail(
                $promotion->academic_period_id
            );

            $eligibility = $eligibilityService->evaluateForWhiteBelt(
                $student,
                $period
            );

            if (!in_array(
                $eligibility['status'],
                ['eligible', 'needs_review'],
                true
            )) {
                throw ValidationException::withMessages([
                    'promotion' => $eligibility['message'],
                ]);
            }

            // Kekurangan usia lebih dari enam bulan wajib
            // mendapatkan alasan tertulis dari Admin Cabang.
            if (
                $eligibility['requires_special_review']
                && empty(trim($validated['approval_note'] ?? ''))
            ) {
                throw ValidationException::withMessages([
                    'approval_note' => 'Alasan tertulis Admin Cabang wajib diisi untuk persetujuan khusus.',
                ]);
            }

            $targetLevel = Level::whereKey($promotion->to_level_id)
                ->where('is_active', true)
                ->firstOrFail();

            if (strtolower(trim($targetLevel->level_name)) !== 'putih') {
                throw ValidationException::withMessages([
                    'promotion' => 'Tingkat tujuan pengajuan tidak valid.',
                ]);
            }

            // Perbarui tingkat siswa.
            $student->update([
                'current_level_id' => $targetLevel->id,
            ]);

            // Simpan riwayat kenaikan tingkat.
            StudentLevelHistory::create([
                'student_id' => $student->id,
                'level_id' => $targetLevel->id,
                'effective_date' => now()->toDateString(),
                'approved_by' => $user->id,
                'notes' => 'Persetujuan kenaikan tingkat. Pengajuan ID: '
                    . $promotion->id,
            ]);

            // Perbarui status pengajuan.
            $promotion->update([
                'status' => 'approved',
                'approved_by' => $user->id,
                'approval_note' => $validated['approval_note'] ?? null,
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'promotion.approved',
                'target_type' => PromotionRequest::class,
                'target_id' => $promotion->id,
                'changes' => [
                    'student_id' => $student->id,
                    'previous_level_id' => $promotion->from_level_id,
                    'new_level_id' => $targetLevel->id,
                    'status' => 'approved',
                    'eligibility_status' => $eligibility['status'],
                    'special_review' => $eligibility['requires_special_review'],
                    'approval_note' => $validated['approval_note'] ?? null,
                ],
                'ip_address' => request()->ip(),
                'outcome' => 'success',
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->back()
            ->with('success', 'Pengajuan disetujui dan tingkat siswa berhasil diperbarui.');
    }

    /**
     * Admin Cabang menolak pengajuan.
     */
    public function reject(
        Request $request,
        PromotionRequest $promotionRequest
    ) {
        $user = auth()->user();

        abort_unless(
            $user->role?->name === 'admin_cabang',
            403,
            'Hanya Admin Cabang yang dapat menolak pengajuan.'
        );

        $validated = $request->validate([
            'approval_note' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        DB::transaction(function () use (
            $promotionRequest,
            $user,
            $validated
        ) {
            $promotion = PromotionRequest::whereKey($promotionRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($promotion->status !== 'submitted') {
                throw ValidationException::withMessages([
                    'promotion' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $promotion->update([
                'status' => 'rejected',
                'approved_by' => $user->id,
                'approval_note' => $validated['approval_note'],
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'promotion.rejected',
                'target_type' => PromotionRequest::class,
                'target_id' => $promotion->id,
                'changes' => [
                    'student_id' => $promotion->student_id,
                    'status' => 'rejected',
                    'approval_note' => $validated['approval_note'],
                ],
                'ip_address' => request()->ip(),
                'outcome' => 'success',
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->back()
            ->with('success', 'Pengajuan kenaikan tingkat berhasil ditolak.');
    }
}
