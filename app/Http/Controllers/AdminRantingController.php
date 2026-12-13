<?php

namespace App\Http\Controllers;

use App\Models\OrganizationalUnit;
use App\Models\Rayon;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminRantingController extends Controller
{
    private function authorizeCabang(): void
    {
        abort_unless(auth()->user()?->role?->name === 'admin_cabang', 403);
    }

    public function index(Request $request)
    {
        $this->authorizeCabang();

        $base = User::whereHas('role', fn ($q) => $q->where('name', 'admin_ranting'));
        $totalAccounts = (clone $base)->count();
        $activeAccounts = (clone $base)->where('status', 'active')->count();
        $nonActiveAccounts = (clone $base)
            ->where(fn ($q) => $q->whereNull('status')->orWhere('status', '!=', 'active'))
            ->count();

        $query = User::with(['role', 'unitAssignment.organizationalUnit', 'unitAssignment.rayon'])
            ->whereHas('role', fn ($q) => $q->where('name', 'admin_ranting'));

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where(function ($q) use ($term) {
                $q->where('name', 'ilike', "%{$term}%")
                    ->orWhere('display_name', 'ilike', "%{$term}%")
                    ->orWhere('username', 'ilike', "%{$term}%")
                    ->orWhere('email', 'ilike', "%{$term}%")
                    ->orWhere('phone', 'ilike', "%{$term}%");
            });
        }

        if ($request->input('status') === 'active') {
            $query->where('status', 'active');
        } elseif ($request->input('status') === 'non_active') {
            $query->where(fn ($q) => $q->whereNull('status')->orWhere('status', '!=', 'active'));
        }

        $accounts = $query->latest()->paginate(10)->withQueryString();

        $units = OrganizationalUnit::query()
            ->whereIn('unit_type', ['RANTING', 'KOMISARIAT'])
            ->where('status', 'active')
            ->with(['rayons' => fn ($q) => $q->where('status', 'active')->orderBy('rayon_name')])
            ->orderBy('unit_name')
            ->get();

        return view('dashboard.admin-ranting-accounts.index', compact(
            'accounts', 'totalAccounts', 'activeAccounts', 'nonActiveAccounts', 'units'
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeCabang();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'organizational_unit_id' => [
                'required',
                Rule::exists('organizational_units', 'id')->where(fn ($q) => $q
                    ->whereIn('unit_type', ['RANTING', 'KOMISARIAT'])->where('status', 'active')),
            ],
            'rayon_id' => ['nullable', 'integer', 'exists:rayons,id'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $rayon = $this->resolveRayon((int) $data['organizational_unit_id'], $data['rayon_id'] ?? null);
        $role = Role::where('name', 'admin_ranting')->firstOrFail();

        DB::transaction(function () use ($data, $rayon, $role) {
            $user = User::create([
                'name' => $data['name'],
                'display_name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'role_id' => $role->id,
                'status' => $data['status'],
            ]);

            $user->unitAssignment()->create([
                'organizational_unit_id' => $data['organizational_unit_id'],
                'rayon_id' => $rayon?->id,
            ]);
        });

        return redirect()->route('dashboard.admin-cabang.admin-ranting.index')
            ->with('success', 'Akun Admin Ranting berhasil dibuat.');
    }

    public function update(Request $request, int $user)
    {
        $this->authorizeCabang();
        $account = $this->findAdminRanting($user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:80', 'alpha_dash', Rule::unique('users', 'username')->ignore($account->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($account->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'organizational_unit_id' => [
                'required',
                Rule::exists('organizational_units', 'id')->where(fn ($q) => $q
                    ->whereIn('unit_type', ['RANTING', 'KOMISARIAT'])->where('status', 'active')),
            ],
            'rayon_id' => ['nullable', 'integer', 'exists:rayons,id'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $rayon = $this->resolveRayon((int) $data['organizational_unit_id'], $data['rayon_id'] ?? null);

        DB::transaction(function () use ($account, $data, $rayon) {
            $update = [
                'name' => $data['name'],
                'display_name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'status' => $data['status'],
            ];

            if (!empty($data['password'])) {
                $update['password'] = Hash::make($data['password']);
            }

            $account->update($update);
            $account->unitAssignment()->updateOrCreate(
                ['user_id' => $account->id],
                [
                    'organizational_unit_id' => $data['organizational_unit_id'],
                    'rayon_id' => $rayon?->id,
                ]
            );
        });

        return redirect()->route('dashboard.admin-cabang.admin-ranting.index')
            ->with('success', 'Akun Admin Ranting berhasil diperbarui.');
    }

    public function updateStatus(int $user)
    {
        $this->authorizeCabang();
        $account = $this->findAdminRanting($user);
        $status = $account->status === 'active' ? 'inactive' : 'active';
        $account->update(['status' => $status]);

        return redirect()->route('dashboard.admin-cabang.admin-ranting.index')
            ->with('success', 'Status akun berhasil diubah menjadi ' . ($status === 'active' ? 'Aktif.' : 'Nonaktif.'));
    }

    public function destroy(int $user)
    {
        $this->authorizeCabang();
        abort_if((int) auth()->id() === $user, 422, 'Akun yang sedang digunakan tidak dapat dihapus.');
        $account = $this->findAdminRanting($user);

        DB::transaction(function () use ($account) {
            // Hapus penugasan lebih dahulu agar tidak meninggalkan data relasi yatim.
            $account->unitAssignment()->delete();
            $account->delete();
        });

        return redirect()->route('dashboard.admin-cabang.admin-ranting.index')
            ->with('success', 'Akun Admin Ranting berhasil dihapus.');
    }

    private function findAdminRanting(int $id): User
    {
        return User::whereKey($id)
            ->whereHas('role', fn ($q) => $q->where('name', 'admin_ranting'))
            ->firstOrFail();
    }

    private function resolveRayon(int $unitId, ?int $rayonId): ?Rayon
    {
        if (!$rayonId) {
            return null; // null berarti akses ke seluruh Rayon pada Ranting tersebut.
        }

        $rayon = Rayon::whereKey($rayonId)
            ->where('organizational_unit_id', $unitId)
            ->where('status', 'active')
            ->first();

        if (!$rayon) {
            throw ValidationException::withMessages([
                'rayon_id' => 'Rayon harus berada di bawah Ranting yang dipilih dan berstatus aktif.',
            ]);
        }

        return $rayon;
    }
}
