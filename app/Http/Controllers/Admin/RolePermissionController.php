<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RolePermissionController extends Controller
{
    /**
     * Menampilkan matriks hak akses Admin Ranting dan Admin Rayon.
     */
    public function index()
    {
        // Role yang boleh dikelola melalui halaman ini.
        $roles = Role::whereIn('name', [
            'admin_ranting',
            'admin_rayon',
        ])->orderBy('name')->get();

        // Ambil seluruh permission, dikelompokkan berdasarkan modul.
        // Permission rbac.manage tidak boleh diberikan kepada role lain.
        $permissions = Permission::where('code', '!=', 'rbac.manage')
            ->orderBy('module')
            ->orderBy('code')
            ->get()
            ->groupBy('module');

        // Ambil ID permission yang aktif untuk setiap role.
        $assignedPermissions = [];

        foreach ($roles as $role) {
            $assignedPermissions[$role->name] =
                $role->permissions()->pluck('permissions.id')->toArray();
        }

        return view('admin.permissions.index', compact(
            'roles',
            'permissions',
            'assignedPermissions'
        ));
    }

    /**
     * Menyimpan perubahan hak akses sebuah role.
     */
    public function update(Request $request, string $role)
    {
        // Batasi hanya dua role yang boleh diperbarui.
        if (!in_array($role, ['admin_ranting', 'admin_rayon'], true)) {
            abort(403, 'Role ini tidak boleh diubah.');
        }

        $targetRole = Role::where('name', $role)->firstOrFail();

        // Validasi data checkbox.
        $validated = $request->validate([
            'permission_ids' => ['sometimes', 'array'],
            'permission_ids.*' => [
                'integer',
                'distinct',
                'exists:permissions,id',
            ],
        ]);

        $permissionIds = $validated['permission_ids'] ?? [];

        // Pastikan permission yang dikirim memang boleh diberikan.
        $allowedIds = Permission::where('code', '!=', 'rbac.manage')
            ->whereIn('id', $permissionIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        if (count($allowedIds) !== count($permissionIds)) {
            throw ValidationException::withMessages([
                'permission_ids' => 'Terdapat hak akses yang tidak diizinkan.',
            ]);
        }

        // Simpan perubahan secara transaksional.
        DB::transaction(function () use ($targetRole, $allowedIds) {
            $targetRole->permissions()->sync($allowedIds);
        });

        return redirect()
            ->route('dashboard.admin-cabang.permissions.index')
            ->with('success', 'Hak akses berhasil diperbarui.');
    }
}
