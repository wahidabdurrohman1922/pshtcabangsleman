<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SimashterInitialDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $now = now();

            /*
            |--------------------------------------------------------------------------
            | HELPER: INSERT MASTER DATA SECARA BATCH
            |--------------------------------------------------------------------------
            | Data yang sudah ada tidak akan ditimpa.
            | Pengambilan ID dilakukan secara berkelompok.
            */

            $insertAndGetIds = function (
                string $table,
                string $uniqueColumn,
                array $records
            ) use ($now): array {
                if (empty($records)) {
                    return [];
                }

                $rows = [];

                foreach ($records as $record) {
                    $rows[] = array_merge(
                        $record,
                        [
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }

                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table($table)->insertOrIgnore($chunk);
                }

                $uniqueValues = array_column($records, $uniqueColumn);

                $ids = DB::table($table)
                    ->whereIn($uniqueColumn, $uniqueValues)
                    ->pluck('id', $uniqueColumn)
                    ->map(fn ($id) => (int) $id)
                    ->all();

                foreach ($uniqueValues as $value) {
                    if (!isset($ids[$value])) {
                        throw new RuntimeException(
                            "Data {$table} tidak ditemukan setelah proses insert: {$value}"
                        );
                    }
                }

                return $ids;
            };

            /*
            |--------------------------------------------------------------------------
            | 1. ROLES
            |--------------------------------------------------------------------------
            */

            $roles = [
                [
                    'name' => 'admin_cabang',
                    'display_name' => 'Admin Cabang',
                    'description' => 'Administrator penuh PSHT Cabang Sleman.',
                    'is_system' => true,
                ],
                [
                    'name' => 'admin_ranting',
                    'display_name' => 'Admin Ranting',
                    'description' => 'Administrator dengan akses sesuai wilayah Ranting.',
                    'is_system' => true,
                ],
                [
                    'name' => 'admin_rayon',
                    'display_name' => 'Admin Rayon',
                    'description' => 'Administrator dengan akses sesuai Rayon.',
                    'is_system' => true,
                ],
                [
                    'name' => 'siswa',
                    'display_name' => 'Siswa PSHT',
                    'description' => 'Pengguna dengan akses data pribadi siswa.',
                    'is_system' => true,
                ],
            ];

            $roleIds = $insertAndGetIds(
                'roles',
                'name',
                $roles
            );

            /*
            |--------------------------------------------------------------------------
            | 2. PERMISSIONS
            |--------------------------------------------------------------------------
            */

            $permissionDefinitions = [
                ['dashboard.view', 'Melihat Dashboard', 'dashboard'],

                ['students.view', 'Melihat Data Siswa', 'students'],
                ['students.create', 'Menambah Siswa', 'students'],
                ['students.update', 'Mengubah Data Siswa', 'students'],
                ['students.delete', 'Menghapus Data Siswa', 'students'],
                ['students.approve', 'Menyetujui Pendaftaran Siswa', 'students'],
                ['students.reject', 'Menolak Pendaftaran Siswa', 'students'],
                ['students.export', 'Ekspor Data Siswa', 'students'],
                ['students.print', 'Mencetak Data Siswa', 'students'],

                ['organizations.view', 'Melihat Organisasi', 'organizations'],
                ['organizations.manage', 'Mengelola Organisasi', 'organizations'],

                ['rayons.view', 'Melihat Rayon', 'rayons'],
                ['rayons.manage', 'Mengelola Rayon', 'rayons'],

                ['promotions.view', 'Melihat Kenaikan Tingkat', 'promotions'],
                ['promotions.submit', 'Mengajukan Kenaikan Tingkat', 'promotions'],
                ['promotions.verify', 'Memverifikasi Kenaikan Tingkat', 'promotions'],
                ['promotions.approve', 'Menyetujui Kenaikan Tingkat', 'promotions'],
                ['promotions.reject', 'Menolak Kenaikan Tingkat', 'promotions'],

                ['authorization.view', 'Melihat Data Pengesahan', 'authorization'],
                ['authorization.manage', 'Mengelola Data Pengesahan', 'authorization'],
                ['authorization.approve', 'Menyetujui Pengesahan', 'authorization'],

                ['finance.view', 'Melihat Keuangan', 'finance'],
                ['finance.manage', 'Mengelola Keuangan', 'finance'],

                ['reports.view', 'Melihat Laporan', 'reports'],
                ['reports.export', 'Ekspor Laporan', 'reports'],
                ['reports.print', 'Mencetak Laporan', 'reports'],

                ['agendas.view', 'Melihat Agenda', 'agendas'],
                ['agendas.manage', 'Mengelola Agenda', 'agendas'],
                ['agendas.approve', 'Menyetujui Agenda', 'agendas'],

                ['accounts.manage', 'Mengelola Akun', 'accounts'],
                ['rbac.manage', 'Mengelola Hak Akses', 'settings'],
                ['settings.manage', 'Mengelola Pengaturan Sistem', 'settings'],
                ['audit.view', 'Melihat Audit Log', 'settings'],
            ];

            $permissions = [];

            foreach ($permissionDefinitions as [$code, $name, $module]) {
                $permissions[] = [
                    'code' => $code,
                    'name' => $name,
                    'module' => $module,
                ];
            }

            $permissionIds = $insertAndGetIds(
                'permissions',
                'code',
                $permissions
            );

            /*
            |--------------------------------------------------------------------------
            | 3. ROLE PERMISSIONS
            |--------------------------------------------------------------------------
            | Relasi yang sudah ada tidak dihapus atau ditimpa.
            */

            $allPermissionCodes = array_column(
                $permissionDefinitions,
                0
            );

            $rolePermissionMap = [
                'admin_cabang' => $allPermissionCodes,

                'admin_ranting' => [
                    'dashboard.view',
                    'students.view',
                    'students.create',
                    'students.update',
                    'students.approve',
                    'students.reject',
                    'organizations.view',
                    'rayons.view',
                    'rayons.manage',
                    'promotions.view',
                    'promotions.submit',
                    'promotions.verify',
                    'promotions.reject',
                    'authorization.view',
                    'reports.view',
                    'reports.export',
                    'reports.print',
                    'agendas.view',
                    'agendas.manage',
                ],

                'admin_rayon' => [
                    'dashboard.view',
                    'students.view',
                    'students.create',
                    'students.update',
                    'promotions.view',
                    'promotions.submit',
                    'authorization.view',
                    'agendas.view',
                ],

                'siswa' => [
                    'dashboard.view',
                    'agendas.view',
                ],
            ];

            $rolePermissionRows = [];

            foreach ($rolePermissionMap as $roleName => $codes) {
                if (!isset($roleIds[$roleName])) {
                    throw new RuntimeException(
                        "Role tidak ditemukan: {$roleName}"
                    );
                }

                foreach ($codes as $code) {
                    if (!isset($permissionIds[$code])) {
                        throw new RuntimeException(
                            "Permission tidak ditemukan: {$code}"
                        );
                    }

                    $rolePermissionRows[] = [
                        'role_id' => $roleIds[$roleName],
                        'permission_id' => $permissionIds[$code],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            foreach (array_chunk($rolePermissionRows, 500) as $chunk) {
                DB::table('role_permissions')->insertOrIgnore($chunk);
            }

            /*
            |--------------------------------------------------------------------------
            | 4. ORGANIZATIONAL UNITS
            |--------------------------------------------------------------------------
            */

            $units = [
                ['RNT-SLM', 'Sleman', 'RANTING'],
                ['RNT-BRH', 'Berbah', 'RANTING'],
                ['RNT-DPK', 'Depok', 'RANTING'],
                ['RNT-GMP', 'Gamping', 'RANTING'],
                ['RNT-KLS', 'Kalasan', 'RANTING'],
                ['RNT-MGR', 'Minggir', 'RANTING'],
                ['RNT-MLT', 'Mlati', 'RANTING'],
                ['RNT-MYD', 'Moyudan', 'RANTING'],
                ['RNT-NGK', 'Ngaglik', 'RANTING'],
                ['RNT-NGP', 'Ngemplak', 'RANTING'],
                ['RNT-PKM', 'Pakem', 'RANTING'],
                ['RNT-PRM', 'Prambanan', 'RANTING'],
                ['RNT-SYN', 'Seyegan', 'RANTING'],
                ['RNT-TMP', 'Tempel', 'RANTING'],
                ['RNT-TRI', 'Turi', 'RANTING'],

                ['KMS-UGM', 'UGM', 'KOMISARIAT'],
                ['KMS-UIN', 'UIN', 'KOMISARIAT'],
                ['KMS-AMK', 'AMIKOM', 'KOMISARIAT'],
                ['KMS-STP', 'STPN', 'KOMISARIAT'],
                ['KMS-UTY', 'UTY', 'KOMISARIAT'],
            ];

            $unitRecords = [];

            foreach ($units as [$code, $name, $type]) {
                $unitRecords[] = [
                    'unit_code' => $code,
                    'unit_name' => $name,
                    'unit_type' => $type,
                    'status' => 'active',
                ];
            }

            $insertAndGetIds(
                'organizational_units',
                'unit_code',
                $unitRecords
            );

            /*
            |--------------------------------------------------------------------------
            | 5. LEVELS
            |--------------------------------------------------------------------------
            */

            $levels = [
                ['Polos', 1],
                ['Jambon', 2],
                ['Hijau', 3],
                ['Putih', 4],
            ];

            $levelRecords = [];

            foreach ($levels as [$name, $order]) {
                $levelRecords[] = [
                    'level_name' => $name,
                    'sort_order' => $order,
                    'is_active' => true,
                ];
            }

            $insertAndGetIds(
                'levels',
                'level_name',
                $levelRecords
            );

            // Pastikan urutan tingkat tidak tertukar.
            $storedLevels = DB::table('levels')
                ->whereIn('level_name', array_column($levels, 0))
                ->get(['level_name', 'sort_order'])
                ->keyBy('level_name');

            foreach ($levels as [$name, $order]) {
                if (
                    !isset($storedLevels[$name]) ||
                    (int) $storedLevels[$name]->sort_order !== $order
                ) {
                    throw new RuntimeException(
                        "Konflik urutan tingkat {$name}. Periksa tabel levels."
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6. JURUSANS
            |--------------------------------------------------------------------------
            */

            $jurusans = [
                'Pencak Silat Ajaran',
                'Pencak Silat Prestasi',
                'Pencak Silat Beladiri Praktis',
                'Pencak Silat Seni & Budaya',
            ];

            $jurusanRecords = [];

            foreach ($jurusans as $name) {
                $jurusanRecords[] = [
                    'name' => $name,
                    'is_active' => true,
                ];
            }

            $insertAndGetIds(
                'jurusans',
                'name',
                $jurusanRecords
            );

            /*
            |--------------------------------------------------------------------------
            | 7. ADMIN CABANG
            |--------------------------------------------------------------------------
            */

            $username = config('simashter.admin.username');
            $adminName = config('simashter.admin.name');
            $adminEmail = config('simashter.admin.email');
            $adminPassword = config('simashter.admin.password');

            if (
                empty($username) ||
                empty($adminName) ||
                empty($adminEmail) ||
                empty($adminPassword)
            ) {
                throw new RuntimeException(
                    'Konfigurasi Admin Cabang belum lengkap. Periksa variabel SIMASHTER_ADMIN di .env.'
                );
            }

            $admin = User::query()
                ->where('username', $username)
                ->first();

            if (!$admin) {
                $emailExists = User::query()
                    ->where('email', $adminEmail)
                    ->exists();

                if ($emailExists) {
                    throw new RuntimeException(
                        'Email Admin Cabang sudah digunakan akun lain.'
                    );
                }

                $admin = new User();

                $admin->name = $adminName;
                $admin->email = $adminEmail;
                $admin->username = $username;
                $admin->display_name = $adminName;
                $admin->role_id = $roleIds['admin_cabang'];
                $admin->status = 'active';
                $admin->approved_at = $now;
                $admin->password = $adminPassword;
                $admin->save();

                $this->command?->info(
                    'Akun Admin Cabang berhasil dibuat.'
                );
            } else {
                if ((int) $admin->role_id !== $roleIds['admin_cabang']) {
                    throw new RuntimeException(
                        'Username Admin Cabang sudah digunakan akun dengan role berbeda.'
                    );
                }

                $this->command?->info(
                    'Akun Admin Cabang sudah ada. Data akun dipertahankan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 8. PERIODE PENDIDIKAN SURO
            |--------------------------------------------------------------------------
            */

            $periodName = config('simashter.period.name');
            $periodStart = config('simashter.period.start_date');
            $periodEnd = config('simashter.period.end_date');
            $ageCutoff = config('simashter.period.age_cutoff_date');

            $dateValues = [
                $periodStart,
                $periodEnd,
                $ageCutoff,
            ];

            $configuredDates = count(
                array_filter($dateValues, fn ($value) => !empty($value))
            );

            if ($configuredDates === 3) {
                if (empty($periodName)) {
                    throw new RuntimeException(
                        'Nama periode pendidikan belum dikonfigurasi.'
                    );
                }

                try {
                    $startDate = CarbonImmutable::parse($periodStart);
                    $endDate = CarbonImmutable::parse($periodEnd);
                    $ageCutoffDate = CarbonImmutable::parse($ageCutoff);
                } catch (\Throwable $exception) {
                    throw new RuntimeException(
                        'Format tanggal periode pendidikan tidak valid.',
                        previous: $exception
                    );
                }

                if ($endDate->lessThanOrEqualTo($startDate)) {
                    throw new RuntimeException(
                        'Tanggal akhir periode harus setelah tanggal mulai.'
                    );
                }

                DB::table('academic_periods')->insertOrIgnore([
                    [
                        'period_name' => $periodName,
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'age_cutoff_date' => $ageCutoffDate->toDateString(),
                        'is_active' => false,
                        'notes' => 'Periode pendidikan berdasarkan siklus Suro.',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ]);

                $this->command?->info(
                    "Periode {$periodName} sudah diperiksa atau dibuat."
                );
            } elseif ($configuredDates === 0) {
                $this->command?->warn(
                    'Periode pendidikan belum dibuat karena tanggal belum dikonfigurasi.'
                );
            } else {
                throw new RuntimeException(
                    'Konfigurasi tanggal periode belum lengkap. Isi ketiga tanggal atau kosongkan semuanya.'
                );
            }

        }, 3);

        $this->command?->info(
            'Seeder awal SIMASHTER berhasil diselesaikan.'
        );
    }
}
