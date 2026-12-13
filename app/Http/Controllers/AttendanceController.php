<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService) {}

    public function index(Request $request)
    {
        $actor = $this->authorizeAttendanceUser($request->user());
        $agendaQuery = Agenda::query()
            ->with(['attendanceSessions' => fn ($q) => $q->withCount('records')->latest('opened_at')])
            ->withCount('attendanceSessions');

        if ($actor->isAdminRanting()) {
            $scope = $this->adminRantingScope($actor);
            $agendaQuery->where('organizational_unit_id', $scope['organizational_unit_id']);
        }

        $agendas = $agendaQuery->latest('start_date')->get();

        if ($request->expectsJson()) return response()->json(['data' => $agendas]);
        return view('dashboard.attendance.index', compact('agendas', 'actor'));
    }

    public function show(Request $request, AttendanceSession $session)
    {
        $actor = $this->authorizeAttendanceUser($request->user());
        $this->ensureSessionVisibleToActor($session, $actor);
        $session->load(['agenda', 'opener:id,name', 'closer:id,name'])->loadCount('records');
        $recordsQuery = $this->attendanceRecordsQuery($session, $actor)
            ->with(['student:id,nis,full_name,organizational_unit_id,rayon_id', 'scanner:id,name'])
            ->latest('attended_at');
        $records = $request->expectsJson() ? $recordsQuery->get() : $recordsQuery->paginate(25)->withQueryString();
        $summaryQuery = $this->attendanceRecordsQuery($session, $actor);
        $summary = [
            'present' => (clone $summaryQuery)->where('status', 'present')->count(),
            'total_records' => (clone $summaryQuery)->count(),
        ];

        if ($request->expectsJson()) return response()->json(['session' => $session, 'summary' => $summary, 'records' => $records]);
        return view('dashboard.attendance.show', compact('session', 'summary', 'records', 'actor'));
    }

    public function open(Request $request, Agenda $agenda): JsonResponse
    {
        $actor = $this->authorizeAttendanceUser($request->user());
        $this->ensureAgendaVisibleToActor($agenda, $actor);
        $validated = $request->validate(['session_name' => ['nullable', 'string', 'max:150']]);
        $session = $this->attendanceService->openSession((int) $agenda->getKey(), $actor, $validated['session_name'] ?? null);
        if (! $request->expectsJson()) {
            return redirect()->route($actor->isAdminCabang() ? 'dashboard.admin-cabang.attendance.show' : 'dashboard.admin-ranting.attendance.show', $session)->with('success', 'Sesi absensi berhasil dibuka.');
        }
        return response()->json(['message' => 'Sesi absensi berhasil dibuka.', 'data' => $session->load('agenda')], 201);
    }

    public function close(Request $request, AttendanceSession $session): JsonResponse
    {
        $actor = $this->authorizeAttendanceUser($request->user());
        $this->ensureSessionVisibleToActor($session, $actor);
        $closed = $this->attendanceService->closeSession($session, $actor);
        if (! $request->expectsJson()) {
            return redirect()->route($actor->isAdminCabang() ? 'dashboard.admin-cabang.attendance.index' : 'dashboard.admin-ranting.attendance.index')->with('success', 'Sesi absensi berhasil ditutup.');
        }
        return response()->json(['message' => 'Sesi absensi berhasil ditutup.', 'data' => $closed->load('agenda')]);
    }

    public function scan(Request $request, AttendanceSession $session): JsonResponse
    {
        $actor = $this->authorizeAttendanceUser($request->user());
        abort_unless($actor->isAdminCabang(), 403, 'Pemindaian QR absensi hanya dapat dilakukan Admin Cabang.');
        $this->ensureSessionVisibleToActor($session, $actor);
        $validated = $request->validate(['token' => ['required', 'string', 'max:512']]);
        $result = $this->attendanceService->recordAttendanceByToken($session, $validated['token'], $actor);
        return response()->json([
            'message' => $result['already_attended'] ? 'Siswa sudah tercatat hadir pada sesi ini.' : 'Kehadiran berhasil dicatat.',
            'already_attended' => $result['already_attended'],
            'data' => $result['record']->load(['student:id,nis,full_name,organizational_unit_id,rayon_id', 'scanner:id,name']),
        ], $result['already_attended'] ? 200 : 201);
    }

    public function records(Request $request, AttendanceSession $session): JsonResponse
    {
        $actor = $this->authorizeAttendanceUser($request->user());
        $this->ensureSessionVisibleToActor($session, $actor);
        $records = $this->attendanceRecordsQuery($session, $actor)
            ->with(['student:id,nis,full_name,gender,organizational_unit_id,rayon_id', 'student.organizationalUnit:id,unit_name,unit_code', 'student.rayon:id,rayon_name,rayon_code', 'scanner:id,name'])
            ->latest('attended_at')->paginate(min(max((int) $request->integer('per_page', 25), 1), 100));
        return response()->json($records);
    }

    private function authorizeAttendanceUser(?User $actor): User
    {
        abort_unless($actor && ($actor->isAdminCabang() || $actor->isAdminRanting()), 403, 'Anda tidak memiliki akses untuk mengelola absensi.');
        if ($actor->isAdminRanting()) $this->adminRantingScope($actor);
        return $actor;
    }

    private function ensureAgendaVisibleToActor(Agenda $agenda, User $actor): void
    {
        if ($actor->isAdminCabang()) return;

        $scope = $this->adminRantingScope($actor);
        abort_unless(
            (string) $agenda->organizational_unit_id === (string) $scope['organizational_unit_id'],
            404
        );
    }

    private function ensureSessionVisibleToActor(AttendanceSession $session, User $actor): void
    {
        if ($actor->isAdminCabang()) return;

        $session->loadMissing('agenda');
        abort_unless($session->agenda, 404);
        $this->ensureAgendaVisibleToActor($session->agenda, $actor);
    }

    private function attendanceRecordsQuery(AttendanceSession $session, User $actor)
    {
        $query = AttendanceRecord::query()->where('attendance_session_id', $session->getKey());
        if ($actor->isAdminCabang()) return $query;
        $scope = $this->adminRantingScope($actor);
        return $query->whereHas('student', function ($q) use ($scope) {
            $q->where('organizational_unit_id', $scope['organizational_unit_id']);
            if ($scope['rayon_id'] !== null) $q->where('rayon_id', $scope['rayon_id']);
        });
    }

    private function adminRantingScope(User $actor): array
    {
        $assignment = $actor->unitAssignment()->with(['organizationalUnit', 'rayon'])->first();
        $unitId = $assignment?->organizational_unit_id;
        $rayonId = $assignment?->rayon_id;
        abort_unless($unitId, 403, 'Penugasan wilayah Admin Ranting belum tersedia.');
        if ($rayonId !== null) abort_unless($assignment->rayon && (string) $assignment->rayon->organizational_unit_id === (string) $unitId, 403, 'Penugasan Rayon tidak sesuai dengan Ranting induknya.');
        return ['organizational_unit_id' => $unitId, 'rayon_id' => $rayonId];
    }
}
