<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\AuditLog;
use App\Models\Jurusan;
use App\Models\Level;
use App\Models\OrganizationalUnit;
use App\Models\Rayon;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Services\StudentNisService;
use App\Services\StudentFileService;
use App\Models\StudentLevelHistory;
use App\Models\StudentJurusanHistory;

class StudentController extends Controller
{
    /**
     * Mengambil role pengguna yang sedang login.
     * Hanya dua role pengelola yang diizinkan.
     */
    private function currentAdminRole(): string
    {
        $role = auth()->user()?->role?->name;

        abort_unless(
            in_array($role, ['admin_cabang', 'admin_ranting'], true),
            403,
            'Sorry lur, Anda tidak memiliki hak akses manajemen data siswa.'
        );

        return $role;
    }

    /**
     * Mengambil penugasan Admin Ranting.
     */
    private function getRantingAssignment(?User $user = null): object
    {
        $user = $user ?? auth()->user();
        $assignment = $user?->unitAssignment;

        abort_if(
            !$assignment,
            403,
            'Akun Admin Ranting belum memiliki akun penugasan wilayah.'
        );

        abort_if(
            !$assignment->organizational_unit_id && !$assignment->rayon_id,
            403,
            'Penugasan wilayah Admin Ranting belum lengkap lur!.'
        );

        if ($assignment->rayon_id) {
            $rayon = Rayon::query()
                ->with('organizationalUnit')
                ->whereKey($assignment->rayon_id)
                ->first();

            abort_if(
                !$rayon ||
                $rayon->status !== 'active' ||
                !$rayon->organizationalUnit ||
                $rayon->organizationalUnit->status !== 'active',
                403,
                'Rayon atau Ranting pada penugasan Admin Ranting sedang tidak aktif.'
            );

            abort_if(
                $assignment->organizational_unit_id &&
                (int) $rayon->organizational_unit_id !== (int) $assignment->organizational_unit_id,
                403,
                'Penugasan Rayon tidak sesuai dengan Ranting induk.'
            );
        }

        if ($assignment->organizational_unit_id) {
            $unit = OrganizationalUnit::query()
                ->whereKey($assignment->organizational_unit_id)
                ->first();

            abort_if(
                !$unit || $unit->status !== 'active',
                403,
                'Ranting/Komisariat pada penugasan Admin Ranting sedang tidak aktif.'
            );
        }

        return $assignment;
    }

    /**
     * Mendapatkan ID Ranting dari penugasan.
     * Jika hanya Rayon yang ditugaskan, ambil Ranting induknya.
     */
    private function assignedUnitId(): ?int
    {
        $assignment = $this->getRantingAssignment();

        if ($assignment->organizational_unit_id) {
            return (int) $assignment->organizational_unit_id;
        }

        $rayon = Rayon::query()
            ->whereKey($assignment->rayon_id)
            ->first();

        abort_if(
            !$rayon,
            403,
            'Rayon pada penugasan Admin Ranting tidak ditemukan.'
        );

        return (int) $rayon->organizational_unit_id;
    }

    /**
     * Membatasi query siswa sesuai hak akses pengguna.
     */
    private function applyUserStudentScope(
        Builder $query,
        User $user
    ): void {
        $role = $user->role?->name;

        abort_unless(
            in_array($role, ['admin_cabang', 'admin_ranting'], true),
            403,
            'Anda tidak memiliki hak akses data siswa.'
        );

        // Semua role hanya dapat melihat siswa di unit aktif.
        // Siswa Ranting juga wajib berada di Rayon aktif yang benar-benar
        // merupakan anak dari Ranting yang tercatat pada data siswa.
        $query->whereHas('organizationalUnit', function (Builder $unitQuery) {
            $unitQuery->where('status', 'active');
        })->where(function (Builder $studentQuery) {
            $studentQuery
                ->whereHas('organizationalUnit', function (Builder $unitQuery) {
                    $unitQuery->where('unit_type', 'KOMISARIAT');
                })
                ->orWhere(function (Builder $rantingStudentQuery) {
                    $rantingStudentQuery
                        ->whereHas('organizationalUnit', function (Builder $unitQuery) {
                            $unitQuery->where('unit_type', 'RANTING');
                        })
                        ->whereHas('rayon', function (Builder $rayonQuery) {
                            $rayonQuery
                                ->where('status', 'active')
                                ->whereColumn(
                                    'rayons.organizational_unit_id',
                                    'students.organizational_unit_id'
                                )
                                ->whereHas('organizationalUnit', function (Builder $unitQuery) {
                                    $unitQuery->where('status', 'active');
                                });
                        });
                });
        });

        if ($role === 'admin_cabang') {
            return;
        }

        $assignment = $this->getRantingAssignment($user);

        if ($assignment->organizational_unit_id) {
            $query->where(
                'organizational_unit_id',
                $assignment->organizational_unit_id
            );
        }

        if ($assignment->rayon_id) {
            $query->where('rayon_id', $assignment->rayon_id);
        }
    }

    /**
     * Menentukan halaman daftar siswa sesuai role.
     */
    private function studentIndexUrl(): string
    {
        return $this->currentAdminRole() === 'admin_cabang'
            ? route('dashboard.admin-cabang.siswa.index')
            : route('dashboard.admin-ranting.siswa.index');
    }

    /**
     * Menampilkan daftar siswa.
     */
    public function index(Request $request)
    {
        $role = $this->currentAdminRole();
        $user = auth()->user();

        $query = Student::query()->with([
            'user',
            'organizationalUnit',
            'rayon',
            'academicPeriod',
            'currentLevel',
        ]);

        // Pengamanan wilayah dilakukan sebelum filter pengguna.
        $this->applyUserStudentScope($query, $user);

        // Pencarian nama, NIS, dan nomor telepon.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'ilike', "%{$search}%")
                    ->orWhere('nis', 'ilike', "%{$search}%")
                    ->orWhere('phone', 'ilike', "%{$search}%");
            });
        }

        // Filter unit organisasi.
        if ($request->filled('unit_id')) {
            $query->where(
                'organizational_unit_id',
                $request->unit_id
            );
        }

        // Filter Rayon.
        if ($request->filled('rayon_id')) {
            $query->where('rayon_id', $request->rayon_id);
        }

        // Filter tingkatan.
        if ($request->filled('level_id')) {
            $query->where(
                'current_level_id',
                $request->level_id
            );
        }

        // Filter status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Maksimal 10 siswa per halaman.
        $students = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Dropdown unit.
        $unitsQuery = OrganizationalUnit::query()
            ->where('status', 'active')
            ->orderBy('unit_name');

        if ($role === 'admin_ranting') {
            $unitsQuery->where(
                'id',
                $this->assignedUnitId()
            );
        }

        $units = $unitsQuery->get();

        // Dropdown Rayon.
        $rayonsQuery = Rayon::query()
            ->with('organizationalUnit')
            ->where('status', 'active')
            ->whereHas('organizationalUnit', fn (Builder $q) => $q->where('status', 'active'))
            ->orderBy('rayon_name');

        if ($role === 'admin_ranting') {
            $assignment = $this->getRantingAssignment();

            if ($assignment->rayon_id) {
                $rayonsQuery->where(
                    'id',
                    $assignment->rayon_id
                );
            } else {
                $rayonsQuery->where(
                    'organizational_unit_id',
                    $this->assignedUnitId()
                );
            }
        }

        $rayons = $rayonsQuery->get();

        $levels = Level::orderBy('sort_order')->get();

        // Statistik sesuai wilayah yang dapat diakses.
        $statisticsQuery = Student::query();

        $this->applyUserStudentScope(
            $statisticsQuery,
            $user
        );

        $totalSiswa = (clone $statisticsQuery)->count();

        $totalAktif = (clone $statisticsQuery)
            ->where('status', 'active')
            ->count();

        $totalPending = (clone $statisticsQuery)
            ->where('status', 'pending')
            ->count();

        return view('dashboard.siswa.index', compact(
            'students',
            'units',
            'rayons',
            'levels',
            'totalSiswa',
            'totalAktif',
            'totalPending'
        ));
    }



    /**
     * Menampilkan laporan cetak seluruh siswa sesuai hak akses dan filter aktif.
     * Data diambil tanpa pagination agar seluruh hasil dapat dicetak.
     */
    public function printAll(Request $request)
    {
        $this->currentAdminRole();
        $user = auth()->user();

        $query = Student::query()->with([
            'user',
            'organizationalUnit',
            'rayon',
            'academicPeriod',
            'currentLevel',
        ]);

        // Terapkan pembatasan wilayah sebelum filter dari pengguna.
        $this->applyUserStudentScope($query, $user);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'ilike', "%{$search}%")
                    ->orWhere('nis', 'ilike', "%{$search}%")
                    ->orWhere('phone', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('unit_id')) {
            $query->where('organizational_unit_id', $request->unit_id);
        }

        if ($request->filled('rayon_id')) {
            $query->where('rayon_id', $request->rayon_id);
        }

        if ($request->filled('level_id')) {
            $query->where('current_level_id', $request->level_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->orderBy('full_name')->get();

        return view('dashboard.siswa.print-all', compact('students'));
    }

    /**
     * Menampilkan formulir tambah siswa.
     */
    public function create()
    {
        $role = $this->currentAdminRole();

        // Unit aktif.
        $unitsQuery = OrganizationalUnit::query()
            ->where('status', 'active')
            ->orderBy('unit_name');

        if ($role === 'admin_ranting') {
            $unitsQuery->where(
                'id',
                $this->assignedUnitId()
            );
        }

        $units = $unitsQuery->get();

        // Rayon aktif.
        $rayonsQuery = Rayon::query()
            ->where('status', 'active')
            ->whereHas('organizationalUnit', fn (Builder $q) => $q->where('status', 'active'))
            ->orderBy('rayon_name');

        if ($role === 'admin_ranting') {
            $assignment = $this->getRantingAssignment();

            if ($assignment->rayon_id) {
                $rayonsQuery->where(
                    'id',
                    $assignment->rayon_id
                );
            } else {
                $rayonsQuery->where(
                    'organizational_unit_id',
                    $this->assignedUnitId()
                );
            }
        }

        $rayons = $rayonsQuery->get();

        // Tingkatan aktif.
        $levelsQuery = Level::query()
            ->where('is_active', true)
            ->orderBy('sort_order');

        // Admin Ranting tidak boleh menambahkan tingkat Putih.
        if ($role === 'admin_ranting') {
            $levelsQuery->whereRaw(
                'LOWER(TRIM(level_name)) <> ?',
                ['putih']
            );
        }

        $levels = $levelsQuery->get();

        $jurusans = Jurusan::where('is_active', true)
            ->orderBy('name')
            ->get();

        $academicPeriods = AcademicPeriod::where('is_active', true)
            ->orderByDesc('start_date')
            ->get();

        return view('dashboard.siswa.create', compact(
            'units',
            'rayons',
            'levels',
            'jurusans',
            'academicPeriods'
        ));
    }

    /**
     * Menyimpan data siswa baru.
     */
    public function store(Request $request)
    {
        $role = $this->currentAdminRole();

        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:180',
            ],

            'nik' => [
                'nullable',
                'digits:16',
                'unique:students,nik',
            ],

            'gender' => [
                'required',
                'in:MALE,FEMALE',
            ],

            'birth_place' => [
                'required',
                'string',
                'max:100',
            ],

            'birth_date' => [
                'required',
                'date',
                'before:today',
            ],

            'religion' => [
                'nullable',
                'string',
                'max:40',
            ],

            'education' => [
                'nullable',
                'string',
                'max:100',
            ],

            'occupation' => [
                'nullable',
                'string',
                'max:100',
            ],

            'organizational_unit_id' => [
                'required',
                'exists:organizational_units,id',
            ],

            'rayon_id' => [
                'nullable',
                'exists:rayons,id',
            ],

            'current_level_id' => [
                'required',
                'exists:levels,id',
            ],

            'jurusan_id' => [
                'required',
                'exists:jurusans,id',
            ],

            'academic_period_id' => [
                'required',
                'exists:academic_periods,id',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'address' => [
                'required',
                'string',
            ],

            'village' => [
                'required',
                'string',
                'max:100',
            ],

            'district' => [
                'required',
                'string',
                'max:100',
            ],

            'regency' => [
                'required',
                'string',
                'max:100',
            ],

            'province' => [
                'required',
                'string',
                'max:100',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'recommendation_document' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ], [
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit.',
            'nik.unique' => 'NIK tersebut sudah terdaftar.',
            'photo.image' => 'Foto harus berupa file gambar.',
            'photo.mimes' => 'Foto hanya boleh JPG, JPEG, atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'recommendation_document.mimes' =>
                'Dokumen rekomendasi hanya boleh PDF, JPG, JPEG, atau PNG.',
            'recommendation_document.max' =>
                'Ukuran dokumen rekomendasi maksimal 5 MB.',
        ]);

        // Validasi unit organisasi.
        $unit = OrganizationalUnit::query()
            ->where('id', $validated['organizational_unit_id'])
            ->where('status', 'active')
            ->first();

        if (!$unit) {
            return back()
                ->withInput()
                ->withErrors([
                    'organizational_unit_id' =>
                        'Unit organisasi tidak aktif atau tidak ditemukan.',
                ]);
        }

        // Admin Ranting hanya boleh menambahkan siswa di wilayah tugasnya.
        if ($role === 'admin_ranting') {
            $allowedUnitId = $this->assignedUnitId();

            if ((int) $unit->id !== $allowedUnitId) {
                abort(
                    403,
                    'Anda tidak boleh menambahkan siswa di Ranting lain.'
                );
            }
        }

        // Validasi Rayon.
        $rayon = null;

        if ($unit->unit_type === 'RANTING') {
            if (empty($validated['rayon_id'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'rayon_id' =>
                            'Rayon wajib dipilih untuk unit Ranting.',
                    ]);
            }

            $rayon = Rayon::query()
                ->where('id', $validated['rayon_id'])
                ->where('organizational_unit_id', $unit->id)
                ->where('status', 'active')
                ->first();

            if (!$rayon) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'rayon_id' =>
                            'Rayon tidak sesuai dengan Ranting yang dipilih.',
                    ]);
            }
        } elseif ($unit->unit_type === 'KOMISARIAT') {
            if (!empty($validated['rayon_id'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'rayon_id' =>
                            'Komisariat tidak menggunakan Rayon.',
                    ]);
            }

            $validated['rayon_id'] = null;
        } else {
            return back()
                ->withInput()
                ->withErrors([
                    'organizational_unit_id' =>
                        'Jenis unit organisasi tidak valid.',
                ]);
        }

        // Admin Ranting tidak boleh memasukkan siswa ke Rayon lain.
        if ($role === 'admin_ranting') {
            $assignment = $this->getRantingAssignment();

            if (
                $assignment->rayon_id &&
                (int) $validated['rayon_id'] !==
                    (int) $assignment->rayon_id
            ) {
                abort(
                    403,
                    'Anda hanya boleh menambahkan siswa pada Rayon penugasan Anda.'
                );
            }
        }

        // Validasi tingkat.
        $level = Level::query()
            ->where('id', $validated['current_level_id'])
            ->where('is_active', true)
            ->first();

        if (!$level) {
            return back()
                ->withInput()
                ->withErrors([
                    'current_level_id' =>
                        'Tingkat tidak aktif atau tidak ditemukan.',
                ]);
        }

        // Admin Ranting tidak boleh menambahkan tingkat Putih.
        if (
            $role === 'admin_ranting' &&
            mb_strtolower(trim($level->level_name)) === 'putih'
        ) {
            abort(
                403,
                'Tingkat Sabuk Putih hanya dapat ditambahkan oleh Admin Cabang.'
            );
        }

        // Validasi jurusan.
        $jurusan = Jurusan::query()
            ->where('id', $validated['jurusan_id'])
            ->where('is_active', true)
            ->first();

        if (!$jurusan) {
            return back()
                ->withInput()
                ->withErrors([
                    'jurusan_id' =>
                        'Jurusan tidak aktif atau tidak ditemukan.',
                ]);
        }

        // Validasi periode akademik.
        $period = AcademicPeriod::query()
            ->where('id', $validated['academic_period_id'])
            ->where('is_active', true)
            ->first();

        if (!$period) {
            return back()
                ->withInput()
                ->withErrors([
                    'academic_period_id' =>
                        'Periode akademik tidak aktif atau tidak ditemukan.',
                ]);
        }

        if (!$period->start_date) {
            return back()
                ->withInput()
                ->withErrors([
                    'academic_period_id' =>
                        'Tanggal mulai periode akademik belum tersedia. NIS tidak dapat diterbitkan.',
                ]);
        }

        // Role teknis untuk akun siswa.
        $studentRole = Role::where('name', 'siswa')->first();

        if (!$studentRole) {
            return back()
                ->withInput()
                ->withErrors([
                    'system' =>
                        'Role teknis siswa belum tersedia.',
                ]);
        }


        $weton = $this->calculateWeton(
            $validated['birth_date']
        );

        $uploadedFiles = [];
        $fileService = app(StudentFileService::class);
        $redirectUrl = $this->studentIndexUrl();

        try {
            $student = DB::transaction(function () use (
                $request,
                $validated,
                $unit,
                $rayon,
                $level,
                $period,
                $studentRole,
                $weton,
                &$uploadedFiles
            ) {
                // Membuat username unik.
                $baseUsername = 'siswa' . str_replace(
                    '-',
                    '',
                    $validated['birth_date']
                );

                $username = $baseUsername;

                while (User::where('username', $username)->exists()) {
                    $username = $baseUsername . random_int(100, 9999);
                }

                // Membuat akun siswa.
                $user = User::create([
                    'name' => $validated['full_name'],
                    'username' => $username,
                    'display_name' => $validated['full_name'],
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'password' => Hash::make(Str::random(40)),
                    'role_id' => $studentRole->id,
                    'status' => 'pending',
                ]);

                // File baru disimpan ke Supabase Storage.
                $photoFile = null;
                if ($request->hasFile('photo')) {
                    $photoFile = app(StudentFileService::class)->store(
                        $request->file('photo'),
                        'students/photos'
                    );
                    $uploadedFiles[] = $photoFile;
                }

                $recommendationFile = null;
                if ($request->hasFile('recommendation_document')) {
                    $recommendationFile = app(StudentFileService::class)->store(
                        $request->file('recommendation_document'),
                        'students/recommendations'
                    );
                    $uploadedFiles[] = $recommendationFile;
                }

                $photoPath = $photoFile['path'] ?? null;
                $photoDisk = $photoFile['disk'] ?? null;
                $recommendationPath = $recommendationFile['path'] ?? null;
                $recommendationDisk = $recommendationFile['disk'] ?? null;

                // Generate NIS otomatis di dalam transaksi database.
                // NIS hanya dibuat saat pendaftaran pertama dan tidak diubah
                // pada proses edit data maupun mutasi Rayon.
                $nis = app(StudentNisService::class)->generate(
                    $unit,
                    $period,
                    $validated['birth_date']
                );

                // Membuat profil siswa.
                $student = Student::create([
                    'user_id' => $user->id,
                    'nis' => $nis,
                    'organizational_unit_id' => $unit->id,
                    'rayon_id' => $rayon?->id,
                    'academic_period_id' => $period->id,
                    'current_level_id' => $level->id,
                    'nik' => $validated['nik'] ?? null,
                    'full_name' => $validated['full_name'],
                    'gender' => $validated['gender'],
                    'birth_place' => $validated['birth_place'],
                    'birth_date' => $validated['birth_date'],
                    'weton' => $weton,
                    'religion' => $validated['religion'] ?? null,
                    'education' => $validated['education'] ?? null,
                    'occupation' => $validated['occupation'] ?? null,
                    'phone' => $validated['phone'],
                    'email' => $validated['email'] ?? null,
                    'address' => $validated['address'],
                    'village' => $validated['village'],
                    'district' => $validated['district'],
                    'regency' => $validated['regency'],
                    'province' => $validated['province'],
                    'photo_path' => $photoPath,
                    'photo_disk' => $photoDisk,
                    'recommendation_document_path' => $recommendationPath,
                    'recommendation_document_disk' => $recommendationDisk,
                    'status' => 'pending',
                ]);
                // Membuat catatan awal verifikasi pendaftaran.
                    DB::table('student_registration_reviews')->insert([
                        'student_id' => $student->id,
                        'status' => 'pending',
                        'reviewed_by' => null,
                        'reviewed_at' => null,
                        'review_note' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                // Catat jurusan awal dari proses pendaftaran.
                        StudentJurusanHistory::create([
                            'student_id' => $student->id,
                            'jurusan_id' => $validated['jurusan_id'],
                            'effective_date' => now()->toDateString(),
                            'changed_by' => auth()->id(),
                            'notes' => 'Penetapan jurusan awal saat pendaftaran siswa.',
                        ]);
                // Catat aktivitas pembuatan siswa.
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'student.created',
                    'target_type' => Student::class,
                    'target_id' => $student->id,
                    'changes' => [
                        'full_name' => $student->full_name,
                        'nis' => $student->nis,
                        'organizational_unit_id' => $unit->id,
                        'rayon_id' => $rayon?->id,
                        'current_level_id' => $level->id,
                    ],
                    'ip_address' => request()->ip(),
                    'outcome' => 'success',
                    'created_at' => now(),
                ]);

                return $student;
            });

        } catch (\Throwable $e) {
            // Transaksi gagal: hapus semua file baru yang sempat tersimpan.
            // Kegagalan cleanup tidak boleh menutupi exception utama.
            foreach ($uploadedFiles as $file) {
                try {
                    $fileService->delete($file['path'], $file['disk']);
                } catch (\Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'system' =>
                        'Data siswa gagal disimpan. Tidak ada data siswa yang disimpan. Periksa kembali data, NIS, dan konfigurasi storage. Detail teknis telah dicatat pada log aplikasi.',
                ]);
        }

        return redirect()
            ->to($redirectUrl)
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

/**
 * Mengambil data siswa berdasarkan kewenangan admin.
 * Query dibatasi di database agar ID siswa dari wilayah lain
 * tidak dapat diakses oleh Admin Ranting.
 */
private function findManagedStudent(int $studentId): Student
{
    $this->currentAdminRole();

    $query = Student::query()
        ->with([
            'user',
            'organizationalUnit',
            'rayon',
            'academicPeriod',
            'currentLevel',
            'levelHistories',
            'jurusanHistories',
            'promotionRequests',
        ]);

    $this->applyUserStudentScope($query, auth()->user());

    return $query->whereKey($studentId)->firstOrFail();
}

/**
 * Menampilkan foto siswa melalui endpoint privat.
 * Hak akses dan status wilayah diperiksa ulang setiap permintaan.
 */

/**
 * Menampilkan foto siswa melalui endpoint privat.
 * Hak akses dan status wilayah tetap diperiksa.
 */
public function photo(int $student)
{
    $record = $this->findManagedStudent($student);
    $path = $record->photo_path;

    abort_unless(
        filled($path),
        404,
        'Foto siswa belum tersedia.'
    );

    $fileService = app(StudentFileService::class);
    $disk = $fileService->disk($record->photo_disk);

    abort_unless(
        $disk->exists($path),
        404,
        'File foto siswa tidak ditemukan.'
    );

    $contents = $disk->get($path);
    $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';

    abort_unless(
        str_starts_with($mimeType, 'image/'),
        415,
        'Format file bukan gambar.'
    );

    return response($contents, 200, [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline',
        'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
        'Pragma' => 'no-cache',
        'X-Content-Type-Options' => 'nosniff',
    ]);
}


/**
 * Mengunduh dokumen rekomendasi melalui endpoint privat.
 */
public function recommendationDocument(int $student)
{
    $record = $this->findManagedStudent($student);
    $path = $record->recommendation_document_path;
    $fileService = app(StudentFileService::class);

    abort_unless(
        $fileService->exists($path, $record->recommendation_document_disk),
        404,
        'Dokumen siswa tidak ditemukan.'
    );

    $extension = pathinfo($path, PATHINFO_EXTENSION);
    $filename = 'dokumen-rekomendasi-' . ($record->nis ?: $record->id)
        . ($extension ? '.' . $extension : '');

    return $fileService->download(
        $path,
        $record->recommendation_document_disk,
        $filename,
        [
        'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',
        'Pragma' => 'no-cache',
        'X-Content-Type-Options' => 'nosniff',
        'Content-Security-Policy' => "default-src 'none'; sandbox",
    ]);
}

/**
 * Menampilkan detail siswa.
 * Akses tetap dibatasi berdasarkan wilayah Admin Ranting.
 */
public function show(int $student)
{
    $record = $this->findManagedStudent($student);

    return view('dashboard.siswa.show', [
        'student' => $record,
    ]);
}

/**
 * Menampilkan formulir edit siswa.
 */
public function edit(int $student)
{
    $record = $this->findManagedStudent($student);
    $role = $this->currentAdminRole();

    $unitsQuery = OrganizationalUnit::query()
        ->orderBy('unit_name');

    if ($role === 'admin_ranting') {
        $unitsQuery->where('id', $this->assignedUnitId());
    }

    $units = $unitsQuery->get();

    $rayonsQuery = Rayon::query()
        ->where('status', 'active')
        ->whereHas('organizationalUnit', fn (Builder $q) => $q->where('status', 'active'))
        ->orderBy('rayon_name');

    if ($role === 'admin_ranting') {
        $assignment = $this->getRantingAssignment();

        if ($assignment->rayon_id) {
            $rayonsQuery->where('id', $assignment->rayon_id);
        } else {
            $rayonsQuery->where(
                'organizational_unit_id',
                $this->assignedUnitId()
            );
        }
    }

    $rayons = $rayonsQuery->get();

    $levelsQuery = Level::query()
        ->where('is_active', true)
        ->orderBy('sort_order');

    if ($role === 'admin_ranting') {
        $levelsQuery->whereRaw(
            'LOWER(TRIM(level_name)) <> ?',
            ['putih']
        );
    }

    $levels = $levelsQuery->get();

    $jurusans = Jurusan::where('is_active', true)
        ->orderBy('name')
        ->get();

    $academicPeriods = AcademicPeriod::where('is_active', true)
        ->orderByDesc('start_date')
        ->get();

    return view('dashboard.siswa.edit', [
        'student' => $record,
        'units' => $units,
        'rayons' => $rayons,
        'levels' => $levels,
        'jurusans' => $jurusans,
        'academicPeriods' => $academicPeriods,
    ]);
}

/**
 * Memperbarui data siswa.
 */
public function update(Request $request, int $student)
{
    $role = $this->currentAdminRole();
    $record = $this->findManagedStudent($student);

    $validated = $request->validate([
        'full_name' => ['required', 'string', 'max:180'],
        'nik' => [
            'nullable',
            'digits:16',
            \Illuminate\Validation\Rule::unique('students', 'nik')
                ->ignore($record->id),
        ],
        'gender' => ['required', 'in:MALE,FEMALE'],
        'birth_place' => ['nullable', 'string', 'max:100'],
        'birth_date' => ['required', 'date', 'before:today'],
        'religion' => ['nullable', 'string', 'max:40'],
        'education' => ['nullable', 'string', 'max:100'],
        'occupation' => ['nullable', 'string', 'max:100'],
        'organizational_unit_id' => [
            'required',
            'exists:organizational_units,id',
        ],
        'rayon_id' => ['nullable', 'exists:rayons,id'],
        'current_level_id' => [
            'required',
            'exists:levels,id',
        ],
        'academic_period_id' => [
            'required',
            'exists:academic_periods,id',
        ],
        'phone' => ['required', 'string', 'max:30'],
        'email' => [
            'nullable',
            'email',
            'max:255',
            \Illuminate\Validation\Rule::unique('users', 'email')
                ->ignore($record->user_id),
        ],
        'address' => ['required', 'string'],
        'village' => ['required', 'string', 'max:100'],
        'district' => ['required', 'string', 'max:100'],
        'regency' => ['required', 'string', 'max:100'],
        'province' => ['required', 'string', 'max:100'],
        'photo' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png',
            'max:2048',
        ],
        'recommendation_document' => [
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ],
    ]);

    $unit = OrganizationalUnit::query()
        ->whereKey($validated['organizational_unit_id'])
        ->where('status', 'active')
        ->firstOrFail();

    if ($role === 'admin_ranting') {
        abort_unless(
            (int) $unit->id === $this->assignedUnitId(),
            403,
            'Anda tidak boleh memindahkan siswa ke Ranting lain.'
        );
    }

    $rayon = null;

    if ($unit->unit_type === 'RANTING') {
        $rayon = Rayon::query()
            ->whereKey($validated['rayon_id'])
            ->where('organizational_unit_id', $unit->id)
            ->where('status', 'active')
            ->first();

        if (!$rayon) {
            return back()->withInput()->withErrors([
                'rayon_id' => 'Rayon harus aktif dan sesuai dengan Ranting yang dipilih.',
            ]);
        }
    } elseif ($unit->unit_type === 'KOMISARIAT') {
        if (!empty($validated['rayon_id'])) {
            return back()->withInput()->withErrors([
                'rayon_id' => 'Komisariat tidak menggunakan Rayon.',
            ]);
        }
    } else {
        abort(422, 'Jenis unit organisasi tidak valid.');
    }

    if ($role === 'admin_ranting') {
        $assignment = $this->getRantingAssignment();

        if (
            $assignment->rayon_id &&
            (int) $rayon?->id !== (int) $assignment->rayon_id
        ) {
            abort(403, 'Anda tidak boleh mengelola Rayon lain.');
        }
    }

    $level = Level::whereKey($validated['current_level_id'])
        ->where('is_active', true)
        ->firstOrFail();

    if (
        $role === 'admin_ranting' &&
        mb_strtolower(trim($level->level_name)) === 'putih'
    ) {
        abort(403, 'Sabuk Putih hanya dapat dikelola Admin Cabang.');
    }

    $period = AcademicPeriod::whereKey(
        $validated['academic_period_id']
    )->where('is_active', true)->firstOrFail();

    $fileService = app(StudentFileService::class);
    $newFiles = [];
    $oldFiles = [];

    try {
        DB::transaction(function () use (
            $request,
            $validated,
            $record,
            $unit,
            $rayon,
            $period,
            $fileService,
            &$newFiles,
            &$oldFiles
        ) {
            $photoPath = $record->photo_path;
            $photoDisk = $record->photo_disk;
            $documentPath = $record->recommendation_document_path;
            $documentDisk = $record->recommendation_document_disk;

            if ($request->hasFile('photo')) {
                $newPhoto = $fileService->store($request->file('photo'), 'students/photos');
                $newFiles[] = $newPhoto;

                if ($record->photo_path) {
                    $oldFiles[] = ['path' => $record->photo_path, 'disk' => $record->photo_disk];
                }

                $photoPath = $newPhoto['path'];
                $photoDisk = $newPhoto['disk'];
            }

            if ($request->hasFile('recommendation_document')) {
                $newDocument = $fileService->store(
                    $request->file('recommendation_document'),
                    'students/recommendations'
                );
                $newFiles[] = $newDocument;

                if ($record->recommendation_document_path) {
                    $oldFiles[] = [
                        'path' => $record->recommendation_document_path,
                        'disk' => $record->recommendation_document_disk,
                    ];
                }

                $documentPath = $newDocument['path'];
                $documentDisk = $newDocument['disk'];
            }

            $record->update([
                'organizational_unit_id' => $unit->id,
                'rayon_id' => $rayon?->id,
                'academic_period_id' => $period->id,
                'current_level_id' => $validated['current_level_id'],
                'nik' => $validated['nik'] ?? null,
                'full_name' => $validated['full_name'],
                'gender' => $validated['gender'],
                'birth_place' => $validated['birth_place'] ?? null,
                'birth_date' => $validated['birth_date'],
                'weton' => $this->calculateWeton($validated['birth_date']),
                'religion' => $validated['religion'] ?? null,
                'education' => $validated['education'] ?? null,
                'occupation' => $validated['occupation'] ?? null,
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'],
                'village' => $validated['village'],
                'district' => $validated['district'],
                'regency' => $validated['regency'],
                'province' => $validated['province'],
                'photo_path' => $photoPath,
                'photo_disk' => $photoDisk,
                'recommendation_document_path' => $documentPath,
                'recommendation_document_disk' => $documentDisk,
            ]);

            $record->user?->update([
                'name' => $validated['full_name'],
                'display_name' => $validated['full_name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'],
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'student.updated',
                'target_type' => Student::class,
                'target_id' => $record->id,
                'changes' => [
                    'full_name' => $record->full_name,
                    'organizational_unit_id' => $unit->id,
                    'rayon_id' => $rayon?->id,
                ],
                'ip_address' => request()->ip(),
                'outcome' => 'success',
                'created_at' => now(),
            ]);
        });
    } catch (\Throwable $e) {
        foreach ($newFiles as $file) {
            try {
                $fileService->delete($file['path'], $file['disk']);
            } catch (\Throwable $cleanupException) {
                report($cleanupException);
            }
        }

        report($e);

        return back()->withInput()->withErrors([
            'system' => 'Perubahan gagal disimpan. Data dan file lama tetap dipertahankan.',
        ]);
    }

    // Cleanup file lama dilakukan setelah commit dan tidak boleh
    // menggagalkan update yang sudah berhasil tersimpan.
    foreach ($oldFiles as $file) {
        try {
            $fileService->delete($file['path'], $file['disk']);
        } catch (\Throwable $cleanupException) {
            report($cleanupException);
        }
    }

    return redirect()
        ->to($this->studentIndexUrl())
        ->with('success', 'Data siswa berhasil diperbarui.');

}


/**
 * Menampilkan daftar pendaftaran siswa yang menunggu verifikasi.
 * Khusus Admin Cabang.
 */
public function verificationIndex()
{
    abort_unless(
        $this->currentAdminRole() === 'admin_cabang',
        403,
        'Hanya Admin Cabang yang dapat melakukan verifikasi pendaftaran.'
    );

    $students = Student::query()
        ->with([
            'user',
            'organizationalUnit',
            'rayon',
            'academicPeriod',
            'currentLevel',
        ])
        ->where('status', 'pending')
        ->orderByDesc('created_at')
        ->paginate(10);

    return view('dashboard.siswa.verifikasi', compact('students'));
}

/**
 * Menyetujui atau menolak pendaftaran siswa.
 * Keputusan dicatat pada student_registration_reviews.
 */
public function verifyRegistration(Request $request, int $student)
{
    abort_unless(
        $this->currentAdminRole() === 'admin_cabang',
        403,
        'Hanya Admin Cabang yang dapat melakukan verifikasi pendaftaran.'
    );

    $validated = $request->validate([
        'decision' => [
            'required',
            'in:approved,rejected',
        ],
        'review_note' => [
            'nullable',
            'string',
            'max:2000',
            'required_if:decision,rejected',
        ],
    ], [
        'decision.required' => 'Keputusan verifikasi wajib dipilih.',
        'decision.in' => 'Keputusan verifikasi tidak valid.',
        'review_note.required_if' => 'Alasan penolakan wajib diisi.',
        'review_note.max' => 'Catatan maksimal 2000 karakter.',
    ]);

    try {
        DB::transaction(function () use ($student, $validated) {

            // Kunci data agar tidak diproses bersamaan.
            $record = Student::query()
                ->with('user')
                ->whereKey($student)
                ->lockForUpdate()
                ->firstOrFail();

            // Pendaftaran hanya dapat diproses satu kali.
            abort_unless(
                $record->status === 'pending',
                422,
                'Pendaftaran ini sudah diproses atau tidak lagi menunggu verifikasi.'
            );

            abort_if(
                !$record->user,
                422,
                'Akun pengguna siswa tidak ditemukan.'
            );

            $decision = $validated['decision'];
            $now = now();

            if ($decision === 'approved') {

                // Aktifkan profil siswa.
                $record->update([
                    'status' => 'active',
                ]);

                // Aktifkan akun siswa dan catat waktu persetujuan.
                $record->user->update([
                    'status' => 'active',
                    'approved_at' => $now,
                ]);

                $message = 'Pendaftaran siswa berhasil disetujui.';
                $auditAction = 'student.registration_approved';

            } else {

                // Profil dan akun dinonaktifkan setelah penolakan.
                $record->update([
                    'status' => 'inactive',
                ]);

                $record->user->update([
                    'status' => 'inactive',
                ]);

                $message = 'Pendaftaran siswa berhasil ditolak.';
                $auditAction = 'student.registration_rejected';
            }

            // Simpan keputusan verifikasi.
            DB::table('student_registration_reviews')->updateOrInsert(
                [
                    'student_id' => $record->id,
                ],
                [
                    'status' => $decision,
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => $now,
                    'review_note' => $validated['review_note'] ?? null,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            // Catat tindakan Admin Cabang pada audit log.
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $auditAction,
                'target_type' => Student::class,
                'target_id' => $record->id,
                'changes' => [
                    'decision' => $decision,
                    'student_status' => $record->status,
                    'user_status' => $record->user->status,
                    'review_note' => $validated['review_note'] ?? null,
                ],
                'ip_address' => request()->ip(),
                'outcome' => 'success',
                'created_at' => $now,
            ]);
        });

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        abort(404, 'Data siswa tidak ditemukan.');

    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        throw $e;

    } catch (\Throwable $e) {
        report($e);

        return back()->withErrors([
            'system' => 'Verifikasi gagal diproses. Tidak ada perubahan yang disimpan.',
        ]);
    }

    return redirect()
        ->route('dashboard.admin-cabang.siswa.verification.index')
        ->with('success', $message);
}


/**
 * Manajemen Tingkatan Sabuk.
 * Khusus Admin Cabang.
 */
public function levelManagementIndex(Request $request)
{
    abort_unless(
        $this->currentAdminRole() === 'admin_cabang',
        403,
        'Manajemen Tingkatan Sabuk hanya dapat diakses Admin Cabang.'
    );

    $user = auth()->user();

    // Master tingkatan beserta jumlah siswa aktif.
    $levels = Level::query()
        ->withCount([
            'students as active_students_count' => function ($query) {
                $query->where('status', 'active');
            },
        ])
        ->orderBy('sort_order')
        ->get();

    // Query siswa dengan relasi yang dibutuhkan.
    $studentQuery = Student::query()->with([
        'user',
        'organizationalUnit',
        'rayon',
        'currentLevel',
    ]);

    $this->applyUserStudentScope($studentQuery, $user);

    if ($request->filled('search')) {
        $search = trim($request->search);

        $studentQuery->where(function ($query) use ($search) {
            $query->where('full_name', 'ilike', "%{$search}%")
                ->orWhere('nis', 'ilike', "%{$search}%");
        });
    }

    if ($request->filled('unit_id')) {
        $studentQuery->where(
            'organizational_unit_id',
            $request->unit_id
        );
    }

    if ($request->filled('rayon_id')) {
        $studentQuery->where('rayon_id', $request->rayon_id);
    }

    if ($request->filled('level_id')) {
        $studentQuery->where(
            'current_level_id',
            $request->level_id
        );
    }

    if ($request->filled('status')) {
        $studentQuery->where('status', $request->status);
    }

    $students = $studentQuery
        ->orderBy('full_name')
        ->paginate(10)
        ->withQueryString();

    // Dropdown Ranting / Komisariat.
    $units = OrganizationalUnit::query()
        ->where('status', 'active')
        ->orderBy('unit_name')
        ->get();

    // Dropdown Rayon.
    $rayons = Rayon::query()
        ->with('organizationalUnit')
        ->where('status', 'active')
        ->whereHas('organizationalUnit', function ($query) {
            $query->where('status', 'active');
        })
        ->orderBy('rayon_name')
        ->get();

    // Statistik total siswa yang dapat diakses Admin Cabang.
    $statisticsQuery = Student::query();

    $this->applyUserStudentScope($statisticsQuery, $user);

    $totalStudents = (clone $statisticsQuery)->count();

    $totalActive = (clone $statisticsQuery)
        ->where('status', 'active')
        ->count();

    $totalPending = (clone $statisticsQuery)
        ->where('status', 'pending')
        ->count();

    // Riwayat kenaikan tingkat.
    // Data hanya ditampilkan; keputusan tetap melalui alur UKT.
    $historyQuery = StudentLevelHistory::query()
        ->with([
            'student.organizationalUnit',
            'student.rayon',
            'level',
            'approver',
        ])
        ->whereHas('student', function ($query) use ($user) {
            $this->applyUserStudentScope($query, $user);
        });

    if ($request->filled('search')) {
        $search = trim($request->search);

        $historyQuery->whereHas('student', function ($query) use ($search) {
            $query->where(function ($studentQuery) use ($search) {
                $studentQuery->where('full_name', 'ilike', "%{$search}%")
                    ->orWhere('nis', 'ilike', "%{$search}%");
            });
        });
    }

    if ($request->filled('level_id')) {
        $historyQuery->where('level_id', $request->level_id);
    }

    $histories = $historyQuery
        ->orderByDesc('effective_date')
        ->orderByDesc('created_at')
        ->paginate(8, ['*'], 'history_page')
        ->withQueryString();

    return view('dashboard.siswa.tingkatan', compact(
        'levels',
        'students',
        'units',
        'rayons',
        'totalStudents',
        'totalActive',
        'totalPending',
        'histories'
    ));
}

/**
 * Mengubah status aktif master tingkatan.
 * Nama dan urutan empat tingkatan tidak diubah melalui method ini.
 */
public function updateLevelStatus(Level $level)
{
    abort_unless(
        $this->currentAdminRole() === 'admin_cabang',
        403,
        'Hanya Admin Cabang yang dapat mengubah status tingkatan.'
    );

    DB::transaction(function () use ($level) {
        $lockedLevel = Level::query()
            ->whereKey($level->id)
            ->lockForUpdate()
            ->firstOrFail();

        $newStatus = !$lockedLevel->is_active;

        // Jangan menonaktifkan tingkat yang masih menjadi
        // tingkat aktif siswa agar master tetap konsisten.
        if (
            !$newStatus &&
            $lockedLevel->students()
                ->where('status', 'active')
                ->exists()
        ) {
            abort(
                422,
                'Tingkatan tidak dapat dinonaktifkan karena masih digunakan siswa aktif.'
            );
        }

        $lockedLevel->update([
            'is_active' => $newStatus,
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'student.level_status_updated',
            'target_type' => Level::class,
            'target_id' => $lockedLevel->id,
            'changes' => [
                'level_name' => $lockedLevel->level_name,
                'is_active' => $newStatus,
            ],
            'ip_address' => request()->ip(),
            'outcome' => 'success',
            'created_at' => now(),
        ]);
    });

    return redirect()
        ->route('dashboard.admin-cabang.siswa.levels.index')
        ->with('success', 'Status tingkatan berhasil diperbarui.');
}


/**
 * Menampilkan manajemen dan riwayat jurusan siswa.
 * Khusus Admin Cabang.
 */
public function jurusanHistoryIndex(Request $request)
{
    abort_unless(
        $this->currentAdminRole() === 'admin_cabang',
        403,
        'Riwayat Jurusan hanya dapat diakses Admin Cabang.'
    );

    $user = auth()->user();

    $studentQuery = Student::query()->with([
        'user',
        'organizationalUnit',
        'rayon',
        'jurusanHistories' => function ($query) {
            $query->with(['jurusan', 'changer'])
                ->orderByDesc('effective_date')
                ->orderByDesc('id');
        },
    ]);

    $this->applyUserStudentScope($studentQuery, $user);

    if ($request->filled('search')) {
        $search = trim($request->search);

        $studentQuery->where(function ($query) use ($search) {
            $query->where('full_name', 'ilike', "%{$search}%")
                ->orWhere('nis', 'ilike', "%{$search}%");
        });
    }

    if ($request->filled('unit_id')) {
        $studentQuery->where(
            'organizational_unit_id',
            $request->unit_id
        );
    }

    if ($request->filled('rayon_id')) {
        $studentQuery->where('rayon_id', $request->rayon_id);
    }

    if ($request->filled('jurusan_id')) {
        $studentQuery->whereHas(
            'jurusanHistories',
            function ($query) use ($request) {
                $query->where('jurusan_id', $request->jurusan_id);
            }
        );
    }

    $students = $studentQuery
        ->orderBy('full_name')
        ->paginate(10)
        ->withQueryString();

    $units = OrganizationalUnit::query()
        ->where('status', 'active')
        ->orderBy('unit_name')
        ->get();

    $rayons = Rayon::query()
        ->with('organizationalUnit')
        ->where('status', 'active')
        ->orderBy('rayon_name')
        ->get();

    $jurusans = Jurusan::query()
        ->orderBy('name')
        ->get();

    $historyQuery = StudentJurusanHistory::query()
        ->with([
            'student.organizationalUnit',
            'student.rayon',
            'jurusan',
            'changer',
        ])
        ->whereHas('student', function ($query) use ($user) {
            $this->applyUserStudentScope($query, $user);
        });

    if ($request->filled('search')) {
        $search = trim($request->search);

        $historyQuery->whereHas('student', function ($query) use ($search) {
            $query->where(function ($studentQuery) use ($search) {
                $studentQuery->where('full_name', 'ilike', "%{$search}%")
                    ->orWhere('nis', 'ilike', "%{$search}%");
            });
        });
    }

    if ($request->filled('jurusan_id')) {
        $historyQuery->where('jurusan_id', $request->jurusan_id);
    }

    $histories = $historyQuery
        ->orderByDesc('effective_date')
        ->orderByDesc('id')
        ->paginate(10, ['*'], 'history_page')
        ->withQueryString();

    $statisticsQuery = Student::query();
    $this->applyUserStudentScope($statisticsQuery, $user);

    $totalStudents = (clone $statisticsQuery)->count();

    $studentsWithJurusan = (clone $statisticsQuery)
        ->whereHas('jurusanHistories')
        ->count();

    $studentsWithoutJurusan = $totalStudents - $studentsWithJurusan;

    $totalHistories = StudentJurusanHistory::query()
        ->whereHas('student', function ($query) use ($user) {
            $this->applyUserStudentScope($query, $user);
        })
        ->count();

    return view('dashboard.siswa.riwayat-jurusan', compact(
        'students',
        'histories',
        'units',
        'rayons',
        'jurusans',
        'totalStudents',
        'studentsWithJurusan',
        'studentsWithoutJurusan',
        'totalHistories'
    ));
}

/**
 * Mencatat penetapan atau perubahan jurusan siswa.
 * Riwayat lama tidak pernah ditimpa atau dihapus.
 */
public function storeJurusanHistory(Request $request, int $student)
{
    abort_unless(
        $this->currentAdminRole() === 'admin_cabang',
        403,
        'Hanya Admin Cabang yang dapat mengelola riwayat jurusan.'
    );

    $validated = $request->validate([
        'jurusan_id' => [
            'required',
            'integer',
            'exists:jurusans,id',
        ],
        'effective_date' => [
            'required',
            'date',
        ],
        'notes' => [
            'nullable',
            'string',
            'max:2000',
        ],
    ]);

    try {
        DB::transaction(function () use (
            $student,
            $validated
        ) {
            $query = Student::query()
                ->whereKey($student)
                ->lockForUpdate();

            $this->applyUserStudentScope(
                $query,
                auth()->user()
            );

            $record = $query->firstOrFail();

            $jurusan = Jurusan::query()
                ->whereKey($validated['jurusan_id'])
                ->where('is_active', true)
                ->first();

            if (!$jurusan) {
                abort(
                    422,
                    'Jurusan tidak aktif atau tidak ditemukan.'
                );
            }

            $latestHistory = StudentJurusanHistory::query()
                ->where('student_id', $record->id)
                ->orderByDesc('effective_date')
                ->orderByDesc('id')
                ->first();

            if (
                $latestHistory &&
                (int) $latestHistory->jurusan_id === (int) $jurusan->id
            ) {
                abort(
                    422,
                    'Siswa sudah tercatat pada jurusan tersebut.'
                );
            }

            $history = StudentJurusanHistory::create([
                'student_id' => $record->id,
                'jurusan_id' => $jurusan->id,
                'effective_date' => $validated['effective_date'],
                'changed_by' => auth()->id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'student.jurusan_changed',
                'target_type' => StudentJurusanHistory::class,
                'target_id' => $history->id,
                'changes' => [
                    'student_id' => $record->id,
                    'student_name' => $record->full_name,
                    'jurusan_id' => $jurusan->id,
                    'jurusan_name' => $jurusan->name,
                    'effective_date' => $validated['effective_date'],
                    'notes' => $validated['notes'] ?? null,
                ],
                'ip_address' => request()->ip(),
                'outcome' => 'success',
                'created_at' => now(),
            ]);
        });

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        abort(404, 'Data siswa tidak ditemukan.');

    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        throw $e;

    } catch (\Throwable $e) {
        report($e);

        return back()
            ->withInput()
            ->withErrors([
                'system' => 'Riwayat jurusan gagal disimpan. Tidak ada perubahan yang disimpan.',
            ]);
    }

    return redirect()
        ->route('dashboard.admin-cabang.siswa.jurusan-history.index')
        ->with('success', 'Riwayat jurusan berhasil dicatat.');
}

/**
 * Mengubah status siswa.
 * Status yang diterima hanya active atau inactive.
 */
public function updateStatus(Request $request, int $student)
{
    $record = $this->findManagedStudent($student);

    $validated = $request->validate([
        'status' => ['required', 'in:active,inactive'],
    ]);

    DB::transaction(function () use ($record, $validated) {
        $record->update([
            'status' => $validated['status'],
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'student.status_updated',
            'target_type' => Student::class,
            'target_id' => $record->id,
            'changes' => [
                'status' => $validated['status'],
            ],
            'ip_address' => request()->ip(),
            'outcome' => 'success',
            'created_at' => now(),
        ]);
    });

    return redirect()
        ->to($this->studentIndexUrl())
        ->with('success', 'Status siswa berhasil diperbarui.');
}

/**
 * Menghapus siswa secara permanen dengan perlindungan relasi.
 */
public function destroy(int $student)
{
    $record = $this->findManagedStudent($student);

    // Jangan hapus siswa yang sudah memiliki riwayat penting.
    if (
        $record->levelHistories()->exists() ||
        $record->jurusanHistories()->exists() ||
        $record->promotionRequests()->exists()
    ) {
        return redirect()
            ->to($this->studentIndexUrl())
            ->withErrors([
                'delete' =>
                    'Siswa memiliki riwayat tingkatan, jurusan, atau pengajuan kenaikan tingkat. Data tidak dihapus demi menjaga riwayat organisasi.',
            ]);
    }

    $photo = ['path' => $record->photo_path, 'disk' => $record->photo_disk];
    $document = [
        'path' => $record->recommendation_document_path,
        'disk' => $record->recommendation_document_disk,
    ];
    $user = $record->user;

    DB::transaction(function () use ($record, $user) {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'student.deleted',
            'target_type' => Student::class,
            'target_id' => $record->id,
            'changes' => [
                'full_name' => $record->full_name,
                'nis' => $record->nis,
            ],
            'ip_address' => request()->ip(),
            'outcome' => 'success',
            'created_at' => now(),
        ]);

        // FK user_id pada students menggunakan cascadeOnDelete.
        // Penghapusan akun akan menghapus profil siswa terkait.
        if ($user) {
            $user->delete();
        } else {
            $record->delete();
        }
    });

    // File dihapus setelah database berhasil; NULL disk = legacy local disk.
    $fileService = app(StudentFileService::class);
    foreach ([$photo, $document] as $file) {
        try {
            $fileService->delete($file['path'], $file['disk']);
        } catch (\Throwable $cleanupException) {
            report($cleanupException);
        }
    }

    return redirect()
        ->to($this->studentIndexUrl())
        ->with('success', 'Data siswa berhasil dihapus.');
}


    /**
     * Menghitung weton berdasarkan tanggal lahir.
     *
     * Referensi:
     * 1 Januari 2000 = Sabtu Legi.
     */
    private function calculateWeton(string $birthDate): string
    {
        $tanggal = new \DateTimeImmutable(
            $birthDate,
            new \DateTimeZone('UTC')
        );

        $referensi = new \DateTimeImmutable(
            '2000-01-01',
            new \DateTimeZone('UTC')
        );

        $selisihHari = (int) $referensi
            ->diff($tanggal)
            ->format('%r%a');

        $hari = [
            'Minggu',
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
        ];

        $pasaran = [
            'Legi',
            'Pahing',
            'Pon',
            'Wage',
            'Kliwon',
        ];
        $indexHari = (($selisihHari % 7) + 7) % 7;
        $indexPasaran = (($selisihHari % 5) + 5) % 5;

        return $hari[$indexHari] . ' ' . $pasaran[$indexPasaran];
    }
}
