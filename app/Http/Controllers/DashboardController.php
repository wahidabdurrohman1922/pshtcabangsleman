<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Level;
use App\Models\OrganizationalUnit;
use App\Models\Rayon;
use App\Models\Agenda;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * =========================================================
     * DASHBOARD ADMIN CABANG
     * =========================================================
     */
    public function adminCabang()
    {
        // 1. Total siswa aktif
        $totalSiswaAktif = Student::where('status', 'active')
            ->count();

        // 2. Rekap siswa aktif berdasarkan tingkatan
        $rekapTingkatan = Level::query()
            ->withCount([
                'students as total_siswa_aktif' => function ($query) {
                    $query->where('status', 'active');
                }
            ])
            ->orderBy('sort_order')
            ->get();

        // 3. Total Ranting aktif
        $totalRanting = OrganizationalUnit::where(
            'unit_type',
            'RANTING'
        )
            ->where('status', 'active')
            ->count();

        // 4. Total Komisariat aktif
        $totalKomisariat = OrganizationalUnit::where(
            'unit_type',
            'KOMISARIAT'
        )
            ->where('status', 'active')
            ->count();

        // 5. Total Rayon aktif
        $totalRayon = Rayon::where('status', 'active')
            ->count();

        // 6. Total CAWAR tahun 2027
        $totalCalonPengesahan = DB::table('authorization_records')
            ->where('target_authorization_year', 2027)
            ->distinct('student_id')
            ->count('student_id');

        // 7. Agenda Cabang terdekat
        $agendaTerdekat = Agenda::query()
            ->where('status', 'terbit')
            ->whereDate('start_date', '>=', today())
            ->orderBy('start_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->limit(5)
            ->get();

        // 8. Kirim data ke Dashboard Admin Cabang
        return view('dashboard.admin-cabang', compact(
            'totalSiswaAktif',
            'rekapTingkatan',
            'totalRanting',
            'totalKomisariat',
            'totalRayon',
            'totalCalonPengesahan',
            'agendaTerdekat'
        ));
    }


    /**
     * =========================================================
     * DASHBOARD ADMIN RANTING
     * =========================================================
     */
    public function adminRanting()
    {
        // 1. Ambil akun yang sedang login
        $user = auth()->user();

        abort_if(
            !$user,
            401,
            'Silakan login terlebih dahulu.'
        );

        // 2. Ambil data penugasan dan relasinya
        $assignment = $user->unitAssignment()
            ->with([
                'organizationalUnit',
                'rayon.organizationalUnit'
            ])
            ->first();

        // Akun wajib memiliki penugasan
        abort_if(
            !$assignment,
            403,
            'Akun Admin Ranting belum memiliki penugasan wilayah.'
        );

        // 3. Tentukan unit organisasi
        if ($assignment->organizational_unit_id) {
            $unit = $assignment->organizationalUnit;
        } elseif ($assignment->rayon_id) {
            // Jika hanya Rayon yang ditugaskan,
            // ambil unit organisasi induknya.
            $unit = $assignment->rayon?->organizationalUnit;
        } else {
            $unit = null;
        }

        abort_if(
            !$unit,
            403,
            'Unit organisasi pada penugasan tidak ditemukan.'
        );

        $unitId = (int) $unit->id;
        $rayonId = $assignment->rayon_id
            ? (int) $assignment->rayon_id
            : null;

        // Pastikan Rayon benar-benar berada dalam unit penugasan.
        if ($rayonId && (int) $assignment->rayon?->organizational_unit_id !== $unitId) {
            abort(
                403,
                'Rayon tidak sesuai dengan unit organisasi yang ditugaskan.'
            );
        }

        // 4. Query dasar siswa sesuai wilayah penugasan
        $studentQuery = Student::query()
            ->where('organizational_unit_id', $unitId);

        // Jika Admin Ranting ditugaskan pada Rayon tertentu,
        // batasi seluruh data hanya pada Rayon tersebut.
        if ($rayonId) {
            $studentQuery->where('rayon_id', $rayonId);
        }

        // 5. Total seluruh siswa
        $totalSiswa = (clone $studentQuery)
            ->count();

        // 6. Total siswa aktif
        $totalSiswaAktif = (clone $studentQuery)
            ->where('status', 'active')
            ->count();

        // 7. Total siswa nonaktif
        // Termasuk seluruh status selain active.
        $totalSiswaNonaktif = (clone $studentQuery)
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhere('status', '!=', 'active');
            })
            ->count();

        // 8. Rekap tingkatan siswa aktif
        $rekapTingkatan = Level::query()
            ->withCount([
                'students as total_siswa_aktif' => function ($query) use ($unitId, $rayonId) {
                    $query->where(
                        'organizational_unit_id',
                        $unitId
                    )
                    ->where('status', 'active');

                    if ($rayonId) {
                        $query->where('rayon_id', $rayonId);
                    }
                }
            ])
            ->orderBy('sort_order')
            ->get();

        // 9. Daftar Rayon sesuai wilayah penugasan
        $rayonQuery = Rayon::query()
            ->where('organizational_unit_id', $unitId)
            ->orderBy('rayon_name');

        if ($rayonId) {
            $rayonQuery->where('id', $rayonId);
        }

        $daftarRayon = $rayonQuery->get();

        // 10. Total Rayon aktif
        $totalRayon = (clone $rayonQuery)
            ->where('status', 'active')
            ->count();

        // 11. Lima siswa terbaru sesuai wilayah penugasan
        $siswaTerbaru = (clone $studentQuery)
            ->with([
                'currentLevel',
                'rayon'
            ])
            ->latest()
            ->limit(5)
            ->get();

        // 12. Kirim seluruh variabel ke Blade
        return view('dashboard.admin-ranting', compact(
            'user',
            'assignment',
            'unit',
            'totalSiswa',
            'totalSiswaAktif',
            'totalSiswaNonaktif',
            'totalRayon',
            'rekapTingkatan',
            'daftarRayon',
            'siswaTerbaru'
        ));
    }
}
