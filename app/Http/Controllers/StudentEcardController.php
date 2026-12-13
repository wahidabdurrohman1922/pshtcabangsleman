<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentEcardSetting;
use App\Models\StudentEcardToken;
use App\Models\User;
use App\Services\StudentEcardService;
use App\Services\StudentFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class StudentEcardController extends Controller
{
    private const QR_DISK = StudentFileService::CLOUD_DISK;

    public function __construct(
        protected StudentEcardService $ecardService,
        protected StudentFileService $fileService,
    ) {}

    public function index(Request $request)
    {
        $actor = $this->authorizeActor($request->user());

        $query = Student::query()
            ->with([
                'organizationalUnit:id,unit_name,unit_code',
                'rayon:id,rayon_name,rayon_code',
                'currentLevel',
                'academicPeriod',
            ])
            ->withCount([
                'ecardTokens as active_ecard_tokens_count' => fn ($q) => $q->whereNull('revoked_at'),
            ]);

        $this->applyAreaScope($query, $actor);

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(fn ($q) => $q
                ->where('full_name', 'ilike', "%{$term}%")
                ->orWhere('nis', 'ilike', "%{$term}%"));
        }

        if ($request->filled('level')) {
            $query->where('current_level_id', $request->query('level'));
        }

        $students = $query->orderBy('full_name')->paginate(20)->withQueryString();
        $setting = StudentEcardSetting::query()->where('is_active', true)->first();

        return view('dashboard.ecard.index', compact('students', 'actor', 'setting'));
    }

    /** Admin Cabang only: issue a new token. */
    public function issue(Request $request, Student $student)
    {
        $actor = $this->authorizeActor($request->user());
        abort_unless($actor->isAdminCabang(), 403, 'Penerbitan QR E-Kartu hanya dapat dilakukan Admin Cabang.');
        abort_unless($student->nis, 422, 'Siswa belum memiliki NIS sehingga E-Kartu belum dapat diterbitkan.');

        // Capture the old active record so its image can be cleaned after reissue.
        $oldToken = $student->ecardTokens()->whereNull('revoked_at')->first();
        $issued = $this->ecardService->issueToken($student, $actor);

        if ($oldToken) {
            try {
                Storage::disk(self::QR_DISK)->delete($this->qrPath($student, $oldToken));
            } catch (\Throwable $e) {
                report($e); // Cleanup failure must not invalidate a successful issuance.
            }
        }

        return redirect()
            ->route('dashboard.admin-cabang.ecard.print', $student)
            ->with('ecard_plain_token', $issued['token'])
            ->with('success', 'QR E-Kartu berhasil diterbitkan. Tunggu sampai QR tersimpan sebelum mencetak.');
    }

    public function print(Request $request, Student $student)
    {
        $actor = $this->authorizeActor($request->user());
        $this->ensureStudentInScope($student, $actor);

        $student->load(['organizationalUnit', 'rayon', 'currentLevel', 'academicPeriod']);
        $token = $request->session()->pull('ecard_plain_token');
        $activeToken = $student->ecardTokens()->whereNull('revoked_at')->latest('id')->first();
        $qrAvailable = $activeToken
            ? $this->fileService->exists($this->qrPath($student, $activeToken), self::QR_DISK)
            : false;
        $qrImageUrl = $activeToken && $qrAvailable
            ? route($this->routePrefix($actor) . 'ecard.qr-image', $student)
            : null;
        $qrStoreUrl = $actor->isAdminCabang()
            ? route('dashboard.admin-cabang.ecard.qr-store', $student)
            : null;

        $setting = StudentEcardSetting::query()->where('is_active', true)->first();

        return view('dashboard.ecard.print', compact(
            'student', 'actor', 'token', 'setting', 'activeToken', 'qrAvailable', 'qrImageUrl', 'qrStoreUrl'
        ));
    }

    /**
     * Admin Cabang only. Accept a QR PNG generated in the browser, then verify
     * that its submitted raw token corresponds to this student's active hash.
     */
    public function storeQrImage(Request $request, Student $student)
    {
        $actor = $this->authorizeActor($request->user());
        abort_unless($actor->isAdminCabang(), 403, 'Penyimpanan QR hanya dapat dilakukan Admin Cabang.');

        $validated = $request->validate([
            'token' => ['required', 'string', 'regex:/\A[a-f0-9]{64}\z/i'],
            'image' => ['required', 'string', 'max:1500000'],
        ]);

        $tokenHash = hash('sha256', $validated['token']);
        $tokenRecord = StudentEcardToken::query()
            ->where('student_id', $student->getKey())
            ->where('token_hash', $tokenHash)
            ->whereNull('revoked_at')
            ->first();

        abort_unless($tokenRecord, 422, 'Token tidak cocok dengan token aktif siswa. Terbitkan ulang QR jika diperlukan.');

        $dataUrl = $validated['image'];
        if (! preg_match('/\Adata:image\/png;base64,([A-Za-z0-9+\/=]+)\z/', $dataUrl, $matches)) {
            throw ValidationException::withMessages(['image' => 'Format gambar QR harus PNG base64.']);
        }

        $binary = base64_decode($matches[1], true);
        if ($binary === false || strlen($binary) > 1024 * 1024 || ! str_starts_with($binary, "\x89PNG\r\n\x1a\n")) {
            throw ValidationException::withMessages(['image' => 'File PNG QR tidak valid atau melebihi batas 1 MB.']);
        }

        $path = $this->qrPath($student, $tokenRecord);
        Storage::disk(self::QR_DISK)->put($path, $binary, [
            'visibility' => 'private',
            'ContentType' => 'image/png',
        ]);

        abort_unless(Storage::disk(self::QR_DISK)->exists($path), 500, 'QR gagal diverifikasi setelah disimpan ke Supabase Storage.');

        return response()->json([
            'success' => true,
            'message' => 'QR berhasil disimpan ke Supabase Storage.',
            'image_url' => route('dashboard.admin-cabang.ecard.qr-image', $student),
        ]);
    }

    /** Serve private QR only after authentication, role and wilayah checks. */
    public function qrImage(Request $request, Student $student): Response
    {
        $actor = $this->authorizeActor($request->user());
        $this->ensureStudentInScope($student, $actor);

        $activeToken = $student->ecardTokens()->whereNull('revoked_at')->latest('id')->first();
        abort_unless($activeToken, 404, 'QR aktif belum tersedia.');

        $path = $this->qrPath($student, $activeToken);
        abort_unless($this->fileService->exists($path, self::QR_DISK), 404, 'Gambar QR belum tersimpan. Minta Admin Cabang menerbitkan ulang QR.');

        return $this->fileService->response($path, self::QR_DISK, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline; filename="ecard-qr-' . $student->getKey() . '.png"',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    private function qrPath(Student $student, StudentEcardToken $token): string
    {
        return 'ecards/qr/' . $student->getKey() . '/' . $token->getKey() . '.png';
    }

    private function authorizeActor(?User $actor): User
    {
        abort_unless($actor && ($actor->isAdminCabang() || $actor->isAdminRanting()), 403, 'Akses E-Kartu ditolak.');
        if ($actor->isAdminRanting()) {
            $this->areaScope($actor);
        }
        return $actor;
    }

    private function areaScope(User $actor): array
    {
        $assignment = $actor->unitAssignment()->with(['organizationalUnit', 'rayon'])->first();
        $unitId = $assignment?->organizational_unit_id;
        $rayonId = $assignment?->rayon_id;

        abort_unless($unitId, 403, 'Penugasan wilayah Admin Ranting belum tersedia.');
        if ($rayonId !== null) {
            abort_unless(
                $assignment->rayon && (string) $assignment->rayon->organizational_unit_id === (string) $unitId,
                403,
                'Penugasan Rayon tidak sesuai dengan Ranting induknya.'
            );
        }

        return ['organizational_unit_id' => $unitId, 'rayon_id' => $rayonId];
    }

    private function applyAreaScope($query, User $actor): void
    {
        if ($actor->isAdminCabang()) {
            return;
        }

        $scope = $this->areaScope($actor);
        $query->where('organizational_unit_id', $scope['organizational_unit_id']);
        if ($scope['rayon_id'] !== null) {
            $query->where('rayon_id', $scope['rayon_id']);
        }
    }

    private function ensureStudentInScope(Student $student, User $actor): void
    {
        if ($actor->isAdminCabang()) {
            return;
        }

        $scope = $this->areaScope($actor);
        abort_unless((string) $student->organizational_unit_id === (string) $scope['organizational_unit_id'], 404);
        if ($scope['rayon_id'] !== null) {
            abort_unless((string) $student->rayon_id === (string) $scope['rayon_id'], 404);
        }
    }

    private function routePrefix(User $actor): string
    {
        return $actor->isAdminCabang() ? 'dashboard.admin-cabang.' : 'dashboard.admin-ranting.';
    }
}
