<?php

namespace App\Http\Controllers;

use App\Models\OrganizationalUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationalUnitController extends Controller
{
    /**
     * Satu halaman untuk seluruh Ranting dan Komisariat.
     */
    public function index(Request $request, string $type): View|RedirectResponse
    {
        $this->validatePageType($type);

        // Gunakan Ranting sebagai URL utama halaman gabungan.
        if ($type !== 'ranting') {
            return redirect()->route(
                'dashboard.admin-cabang.organizational-units.index',
                array_merge(['type' => 'ranting'], $request->query())
            );
        }

        $query = OrganizationalUnit::query()
            ->withCount('rayons')
            ->whereIn('unit_type', ['RANTING', 'KOMISARIAT']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder->where('unit_name', 'ilike', "%{$search}%")
                    ->orWhere('unit_code', 'ilike', "%{$search}%")
                    ->orWhere('chairperson', 'ilike', "%{$search}%");
            });
        }

        if ($request->input('status') === 'active') {
            $query->where('status', 'active');
        } elseif ($request->input('status') === 'inactive') {
            $query->where('status', 'inactive');
        }

        if (in_array($request->input('unit_type'), ['RANTING', 'KOMISARIAT'], true)) {
            $query->where('unit_type', $request->input('unit_type'));
        }

        $units = $query->orderBy('unit_name')
            ->paginate(10)
            ->withQueryString();

        $baseQuery = OrganizationalUnit::query()
            ->whereIn('unit_type', ['RANTING', 'KOMISARIAT']);

        return view('admin.organizational-units.index', [
            'type' => 'ranting',
            'typeLabel' => 'Wilayah Organisasi',
            'unitType' => null,
            'units' => $units,
            'totalUnits' => (clone $baseQuery)->count(),
            'activeUnits' => (clone $baseQuery)->where('status', 'active')->count(),
            'inactiveUnits' => (clone $baseQuery)->where('status', 'inactive')->count(),
            'rantingUnits' => (clone $baseQuery)->where('unit_type', 'RANTING')->count(),
            'komisariatUnits' => (clone $baseQuery)->where('unit_type', 'KOMISARIAT')->count(),
            'editingUnit' => null,
            'formMode' => null,
        ]);
    }

    /**
     * Menampilkan satu formulir tambah untuk kedua jenis unit.
     */
    public function create(string $type): View
    {
        $this->validatePageType($type);

        return $this->formView(null, 'create');
    }

    /**
     * Menyimpan Ranting atau Komisariat berdasarkan pilihan form.
     */
    public function store(Request $request, string $type): RedirectResponse
    {
        $this->validatePageType($type);

        $validated = $this->validateUnit($request);

        DB::transaction(function () use ($validated) {
            OrganizationalUnit::create([
                ...$validated,
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('dashboard.admin-cabang.organizational-units.index', [
                'type' => 'ranting',
            ])
            ->with('toast', [
                'type' => 'success',
                'title' => 'Data berhasil ditambahkan',
                'message' => $validated['unit_name'] . ' berhasil ditambahkan ke Manajemen Wilayah.',
            ]);
    }

    /**
     * Menampilkan formulir edit.
     */
    public function edit(
        string $type,
        OrganizationalUnit $organizationalUnit
    ): View {
        $this->validatePageType($type);
        $this->ensureValidUnit($organizationalUnit, $type);

        return $this->formView($organizationalUnit, 'edit');
    }

    /**
     * Memperbarui data unit organisasi.
     */
    public function update(
        Request $request,
        string $type,
        OrganizationalUnit $organizationalUnit
    ): RedirectResponse {
        $this->validatePageType($type);
        $this->ensureValidUnit($organizationalUnit, $type);

        $validated = $this->validateUnit($request, $organizationalUnit);

        // Perubahan jenis dan pemeriksaan relasi dilakukan dalam transaksi
        // agar konsisten ketika ada perubahan data Rayon secara bersamaan.
        DB::transaction(function () use ($organizationalUnit, $validated) {
            $unit = OrganizationalUnit::query()
                ->whereKey($organizationalUnit->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $unit->unit_type === 'RANTING'
                && $validated['unit_type'] === 'KOMISARIAT'
                && $unit->rayons()->exists()
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'unit_type' => 'Ranting ini masih memiliki Rayon. Hapus atau pindahkan hubungan Rayon terlebih dahulu sebelum mengubah jenis organisasi.',
                ]);
            }

            $unit->update($validated);
        });

        return redirect()
            ->route('dashboard.admin-cabang.organizational-units.index', [
                'type' => 'ranting',
            ])
            ->with('toast', [
                'type' => 'success',
                'title' => 'Perubahan berhasil disimpan',
                'message' => $validated['unit_name'] . ' berhasil diperbarui.',
            ]);
    }

    /**
     * Mengaktifkan atau menonaktifkan unit.
     * Data tidak dihapus secara permanen.
     */
    public function updateStatus(
        Request $request,
        string $type,
        OrganizationalUnit $organizationalUnit
    ): RedirectResponse {
        $this->validatePageType($type);
        $this->ensureValidUnit($organizationalUnit, $type);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $active = $validated['status'] === 'active';
        $deactivatedRayonCount = 0;

        DB::transaction(function () use (
            $organizationalUnit,
            $validated,
            &$deactivatedRayonCount
        ) {
            // Kunci Ranting induk selama perubahan status dan penonaktifan Rayon.
            $unit = OrganizationalUnit::query()
                ->whereKey($organizationalUnit->id)
                ->lockForUpdate()
                ->firstOrFail();

            $unit->update(['status' => $validated['status']]);

            // Rayon tidak boleh aktif jika Ranting induknya dinonaktifkan.
            // Pengaktifan kembali Ranting tidak otomatis mengaktifkan Rayon.
            if ($unit->unit_type === 'RANTING' && $validated['status'] === 'inactive') {
                $rayons = $unit->rayons()->lockForUpdate()->get();
                $deactivatedRayonCount = $rayons
                    ->where('status', '!=', 'inactive')
                    ->count();

                $unit->rayons()->update(['status' => 'inactive']);
            }
        });

        $message = $organizationalUnit->unit_name .
            ($active
                ? ' sekarang berstatus aktif.'
                : ' sekarang berstatus nonaktif.');

        if (!$active && $organizationalUnit->unit_type === 'RANTING') {
            $message .= ' Seluruh Rayon di bawah Ranting ini juga dinonaktifkan (' .
                $deactivatedRayonCount . ' Rayon berubah status).';
        }

        return redirect()
            ->route('dashboard.admin-cabang.organizational-units.index', [
                'type' => 'ranting',
            ])
            ->with('toast', [
                'type' => 'success',
                'title' => $active ? 'Unit berhasil diaktifkan' : 'Unit dan Rayon terkait berhasil dinonaktifkan',
                'message' => $message . ' Data dan riwayat tetap tersimpan.',
            ]);
    }

    /**
     * Data untuk halaman daftar dan formulir.
     */
    private function formView(
        ?OrganizationalUnit $editingUnit,
        string $formMode
    ): View {
        $baseQuery = OrganizationalUnit::query()
            ->whereIn('unit_type', ['RANTING', 'KOMISARIAT']);

        $units = (clone $baseQuery)
            ->withCount('rayons')
            ->orderBy('unit_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.organizational-units.index', [
            'type' => 'ranting',
            'typeLabel' => 'Wilayah Organisasi',
            'unitType' => null,
            'units' => $units,
            'totalUnits' => (clone $baseQuery)->count(),
            'activeUnits' => (clone $baseQuery)->where('status', 'active')->count(),
            'inactiveUnits' => (clone $baseQuery)->where('status', 'inactive')->count(),
            'rantingUnits' => (clone $baseQuery)->where('unit_type', 'RANTING')->count(),
            'komisariatUnits' => (clone $baseQuery)->where('unit_type', 'KOMISARIAT')->count(),
            'editingUnit' => $editingUnit,
            'formMode' => $formMode,
        ]);
    }

    /**
     * Validasi data form.
     */
    private function validateUnit(
        Request $request,
        ?OrganizationalUnit $unit = null
    ): array {
        return $request->validate([
            'unit_type' => [
                'required',
                Rule::in(['RANTING', 'KOMISARIAT']),
            ],
            'unit_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('organizational_units', 'unit_code')
                    ->ignore($unit?->id),
            ],
            'unit_name' => ['required', 'string', 'max:150'],
            'chairperson' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:5000'],
        ], [
            'unit_type.required' => 'Jenis organisasi wajib dipilih.',
            'unit_type.in' => 'Jenis organisasi tidak valid.',
            'unit_code.unique' => 'Kode organisasi sudah digunakan.',
            'unit_name.required' => 'Nama organisasi wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);
    }

    /**
     * URL lama ranting dan komisariat tetap diterima.
     */
    private function validatePageType(string $type): void
    {
        abort_unless(
            in_array($type, ['ranting', 'komisariat'], true),
            404
        );
    }

    /**
     * Pastikan unit memang Ranting atau Komisariat.
     */
    private function ensureValidUnit(
        OrganizationalUnit $unit,
        string $type
    ): void {
        $expectedUnitType = strtoupper($type);

        abort_unless(
            in_array($unit->unit_type, ['RANTING', 'KOMISARIAT'], true)
            && $unit->unit_type === $expectedUnitType,
            404
        );
    }
}