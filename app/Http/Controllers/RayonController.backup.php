<?php

namespace App\Http\Controllers;

use App\Models\OrganizationalUnit;
use App\Models\Rayon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RayonController extends Controller
{
    /**
     * Memeriksa apakah pengguna adalah Admin Ranting.
     */
    private function isAdminRanting(Request $request): bool
    {
        return $request->user()->role->name === 'admin_ranting';
    }

    /**
     * Mengambil ID Ranting penugasan Admin Ranting.
     * Menggunakan tabel user_unit_assignments.
     */
    private function assignedUnitId(Request $request): int
    {
        $unitId = DB::table('user_unit_assignments')
            ->where('user_id', $request->user()->id)
            ->value('organizational_unit_id');

        if (!$unitId) {
            abort(403, 'Akun Admin Ranting belum memiliki penugasan wilayah.');
        }

        return (int) $unitId;
    }

    /**
     * Membatasi query Rayon sesuai wilayah pengguna.
     */
    private function rayonQueryForUser(Request $request)
    {
        $query = Rayon::query();

        if ($this->isAdminRanting($request)) {
            $query->where(
                'organizational_unit_id',
                $this->assignedUnitId($request)
            );
        }

        return $query;
    }

    /**
     * Memastikan Rayon berada dalam wilayah pengguna.
     */
    private function authorizeRayon(
        Request $request,
        Rayon $rayon
    ): void {
        if (
            $this->isAdminRanting($request) &&
            (int) $rayon->organizational_unit_id !== $this->assignedUnitId($request)
        ) {
            abort(403, 'Anda tidak memiliki akses ke Rayon di luar wilayah penugasan.');
        }
    }

    /**
     * Menampilkan daftar Rayon.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $baseQuery = $this->rayonQueryForUser($request);

        $rayons = (clone $baseQuery)
            ->with('organizationalUnit')
            ->withCount('students')
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('rayon_name', 'ilike', "%{$search}%")
                        ->orWhere('rayon_code', 'ilike', "%{$search}%")
                        ->orWhereHas('organizationalUnit', function ($unitQuery) use ($search) {
                            $unitQuery->where('unit_name', 'ilike', "%{$search}%");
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
        $rantingQuery = OrganizationalUnit::query()
            ->where('unit_type', 'RANTING')
            ->where('status', 'active')
            ->orderBy('unit_name');

        if ($this->isAdminRanting($request)) {
            $rantingQuery->where(
                'id',
                $this->assignedUnitId($request)
            );
        }

        $rantings = $rantingQuery->get();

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
        $isAdminRanting = $this->isAdminRanting($request);

        $rules = [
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
        ];

        if ($isAdminRanting) {
            $unitId = $this->assignedUnitId($request);

            $rules['organizational_unit_id'] = [
                'required',
                'integer',
                Rule::in([$unitId]),
            ];
        } else {
            $rules['organizational_unit_id'] = [
                'required',
                'integer',
                Rule::exists('organizational_units', 'id')
                    ->where(fn ($query) => $query
                        ->where('unit_type', 'RANTING')
                        ->where('status', 'active')),
            ];
        }

        $validated = $request->validate($rules, [
            'organizational_unit_id.required' => 'Ranting induk wajib dipilih.',
            'organizational_unit_id.exists' => 'Ranting induk tidak valid atau tidak aktif. Komisariat tidak dapat dipilih.',
            'organizational_unit_id.in' => 'Anda hanya dapat menambahkan Rayon pada Ranting penugasan Anda.',
            'rayon_code.unique' => 'Kode Rayon sudah digunakan.',
            'rayon_name.required' => 'Nama Rayon wajib diisi.',
        ]);

        // Admin Ranting tidak boleh menentukan wilayah lain.
        if ($isAdminRanting) {
            $validated['organizational_unit_id'] = $this->assignedUnitId($request);
        }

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
        $this->authorizeRayon($request, $rayon);

        $rantingQuery = OrganizationalUnit::query()
            ->where('unit_type', 'RANTING')
            ->where('status', 'active')
            ->orderBy('unit_name');

        if ($this->isAdminRanting($request)) {
            $rantingQuery->where(
                'id',
                $this->assignedUnitId($request)
            );
        }

        $rantings = $rantingQuery->get();

        return view('dashboard.rayons.edit', compact(
            'rayon',
            'rantings'
        ));
    }

    /**
     * Memperbarui data Rayon.
     */
    public function update(
        Request $request,
        Rayon $rayon
    ): RedirectResponse {
        $this->authorizeRayon($request, $rayon);

        $isAdminRanting = $this->isAdminRanting($request);

        $rules = [
            'rayon_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rayons', 'rayon_code')
                    ->ignore($rayon->id),
            ],
            'rayon_name' => [
                'required',
                'string',
                'max:150',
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
        ];

        if ($isAdminRanting) {
            $unitId = $this->assignedUnitId($request);

            $rules['organizational_unit_id'] = [
                'required',
                'integer',
                Rule::in([$unitId]),
            ];
        } else {
            $rules['organizational_unit_id'] = [
                'required',
                'integer',
                Rule::exists('organizational_units', 'id')
                    ->where(fn ($query) => $query
                        ->where('unit_type', 'RANTING')
                        ->where('status', 'active')),
            ];
        }

        $validated = $request->validate($rules, [
            'organizational_unit_id.required' => 'Ranting induk wajib dipilih.',
            'organizational_unit_id.exists' => 'Ranting induk tidak valid atau tidak aktif.',
            'organizational_unit_id.in' => 'Anda tidak dapat memindahkan Rayon ke Ranting lain.',
            'rayon_code.unique' => 'Kode Rayon sudah digunakan.',
        ]);

        if ($isAdminRanting) {
            $validated['organizational_unit_id'] = $this->assignedUnitId($request);
        }

        $rayon->update($validated);

        return redirect()
            ->route('dashboard.admin-cabang.rayons.index')
            ->with('success', 'Data Rayon berhasil diperbarui.');
    }

    /**
     * Menghapus Rayon jika belum memiliki data siswa.
     */
    public function destroy(
        Request $request,
        Rayon $rayon
    ): RedirectResponse {
        $this->authorizeRayon($request, $rayon);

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
