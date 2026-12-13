<?php

namespace App\Http\Controllers;

use App\Models\OrganizationalUnit;
use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RayonController extends Controller
{
    /**
     * Memastikan seluruh aksi controller hanya dapat dilakukan Admin Cabang.
     * Middleware role pada routes/web.php tetap menjadi lapisan perlindungan utama.
     */
    private function ensureAdminCabang(Request $request): void
    {
        abort_unless(
            $request->user()?->role?->name === 'admin_cabang',
            403,
            'Anda tidak memiliki hak akses untuk mengelola data Rayon.'
        );
    }

    /**
     * Menampilkan daftar Rayon, pencarian, dan statistik.
     */
    public function index(Request $request): View
    {
        $this->ensureAdminCabang($request);

        $search = $request->query('search');

        $baseQuery = Rayon::query();

        $rayons = (clone $baseQuery)
            ->with('organizationalUnit')
            ->withCount('students')
            ->when($search !== null && trim((string) $search) !== '', function ($query) use ($search) {
                $keyword = trim((string) $search);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery
                        ->where('rayon_name', 'ilike', "%{$keyword}%")
                        ->orWhere('rayon_code', 'ilike', "%{$keyword}%")
                        ->orWhereHas('organizationalUnit', function ($unitQuery) use ($keyword) {
                            $unitQuery->where('unit_name', 'ilike', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('rayon_name')
            ->paginate(15)
            ->withQueryString();

        $totalRayon = (clone $baseQuery)->count();

        $totalRayonAktif = (clone $baseQuery)
            ->where('status', 'active')
            ->count();

        return view('dashboard.rayons.index', compact(
            'rayons',
            'search',
            'totalRayon',
            'totalRayonAktif'
        ));
    }

    /**
     * Menampilkan formulir tambah Rayon.
     */
    public function create(Request $request): View
    {
        $this->ensureAdminCabang($request);

        $rantings = OrganizationalUnit::query()
            ->where('unit_type', 'RANTING')
            ->where('status', 'active')
            ->orderBy('unit_name')
            ->get();

        if ($rantings->isEmpty()) {
            abort(403, 'Tidak ada Ranting aktif yang dapat digunakan.');
        }

        return view('dashboard.rayons.create', compact('rantings'));
    }

    /**
     * Menyimpan Rayon baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdminCabang($request);

        $validated = $request->validate([
            'rayon_code' => [
                'required',
                'string',
                'max:50',
                'unique:rayons,rayon_code',
            ],
            'rayon_name' => [
                'required',
                'string',
                'max:150',
            ],
            'organizational_unit_id' => [
                'required',
                'integer',
                Rule::exists('organizational_units', 'id')
                    ->where(fn ($query) => $query
                        ->where('unit_type', 'RANTING')
                        ->where('status', 'active')),
            ],
            'chairperson' => [
                'nullable',
                'string',
                'max:150',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ], [
            'organizational_unit_id.required' => 'Ranting induk wajib dipilih.',
            'organizational_unit_id.exists' => 'Ranting induk tidak valid atau tidak aktif. Komisariat tidak dapat dipilih.',
            'rayon_code.unique' => 'Kode Rayon sudah digunakan.',
            'rayon_name.required' => 'Nama Rayon wajib diisi.',
        ]);

        Rayon::create($validated);

        return redirect()
            ->route('dashboard.admin-cabang.rayons.index')
            ->with('success', 'Data Rayon berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit Rayon.
     */
    public function edit(Request $request, Rayon $rayon): View
    {
        $this->ensureAdminCabang($request);

        $rantings = OrganizationalUnit::query()
            ->where('unit_type', 'RANTING')
            ->where('status', 'active')
            ->orderBy('unit_name')
            ->get();

        return view('dashboard.rayons.edit', compact(
            'rayon',
            'rantings'
        ));
    }

    /**
     * Memperbarui data Rayon.
     */
    public function update(Request $request, Rayon $rayon): RedirectResponse
    {
        $this->ensureAdminCabang($request);

        $validated = $request->validate([
            'rayon_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rayons', 'rayon_code')->ignore($rayon->id),
            ],
            'rayon_name' => [
                'required',
                'string',
                'max:150',
            ],
            'organizational_unit_id' => [
                'required',
                'integer',
                Rule::exists('organizational_units', 'id')
                    ->where(fn ($query) => $query
                        ->where('unit_type', 'RANTING')
                        ->where('status', 'active')),
            ],
            'chairperson' => [
                'nullable',
                'string',
                'max:150',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ], [
            'organizational_unit_id.required' => 'Ranting induk wajib dipilih.',
            'organizational_unit_id.exists' => 'Ranting induk tidak valid atau tidak aktif.',
            'rayon_code.unique' => 'Kode Rayon sudah digunakan.',
        ]);

        $rayon->update($validated);

        return redirect()
            ->route('dashboard.admin-cabang.rayons.index')
            ->with('success', 'Data Rayon berhasil diperbarui.');
    }

    /**
     * Menghapus Rayon jika belum memiliki data siswa.
     */
    public function destroy(Request $request, Rayon $rayon): RedirectResponse
    {
        $this->ensureAdminCabang($request);

        if ($rayon->students()->exists()) {
            return redirect()
                ->route('dashboard.admin-cabang.rayons.index')
                ->with(
                    'error',
                    'Rayon tidak dapat dihapus karena masih memiliki data siswa. Nonaktifkan Rayon jika sudah tidak digunakan.'
                );
        }

        $rayon->delete();

        return redirect()
            ->route('dashboard.admin-cabang.rayons.index')
            ->with('success', 'Data Rayon berhasil dihapus.');
    }
}
