<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class AgendaController extends Controller
{
    private const CATEGORIES = [
        'Organisasi',
        'Latihan Gabungan',
        'Pengesahan',
        'Kejuaraan',
        'Rapat Cabang',
        'Bakti Sosial',
        'Pelatihan (T.o.T)',
        'Kegiatan Lainnya',
    ];

    private const STATUSES = [
        'draft',
        'terbit',
        'selesai',
        'dibatalkan',
    ];

    /**
     * Menampilkan daftar agenda.
     */
    public function index(Request $request)
    {
        $query = Agenda::with('creator')
            ->withCount('documentations');

        // Pencarian agenda.
        if ($request->filled('q')) {
            $term = trim($request->q);

            $query->where(function ($q) use ($term) {
                $q->where('title', 'ilike', "%{$term}%")
                    ->orWhere('location', 'ilike', "%{$term}%")
                    ->orWhere(
                        'person_in_charge',
                        'ilike',
                        "%{$term}%"
                    );
            });
        }

        // Filter status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $agendas = $query
            ->orderByDesc('start_date')
            ->orderByDesc('start_time')
            ->paginate(12)
            ->withQueryString();

        return view('dashboard.agenda.index', [
            'agendas' => $agendas,
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Form tambah agenda.
     */
    public function create()
    {
        return view('dashboard.agenda.create', [
            'agenda' => new Agenda(),
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Menyimpan agenda baru.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['created_by'] = $request->user()->id;

        // Menampung file baru agar bisa dibersihkan
        // jika transaksi database mengalami kegagalan.
        $uploadedPaths = [];

        try {
            // Upload poster.
            if ($request->hasFile('poster')) {
                $posterPath = $request->file('poster')
                    ->store('agendas/posters', 'public');

                $uploadedPaths[] = $posterPath;
                $data['poster_path'] = $posterPath;
            }

            unset(
                $data['poster'],
                $data['documentations']
            );

            // Upload dokumentasi sebelum transaksi database.
            $documentationPaths = $this->uploadDocumentations(
                $request,
                $uploadedPaths
            );

            // Simpan agenda dan dokumentasi dalam satu transaksi.
            $agenda = DB::transaction(function () use (
                $data,
                $documentationPaths
            ) {
                $agenda = Agenda::create($data);

                foreach ($documentationPaths as $path) {
                    $agenda->documentations()->create([
                        'file_path' => $path,
                    ]);
                }

                return $agenda;
            });

        } catch (Throwable $e) {
            // Bersihkan file baru jika proses gagal.
            $this->deleteStoredFiles($uploadedPaths);

            throw $e;
        }

        return redirect()
            ->route('dashboard.admin-cabang.agenda.show', $agenda)
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    /**
     * Detail agenda.
     */
    public function show(Agenda $agenda)
    {
        $agenda->load([
            'creator',
            'documentations',
        ]);

        return view(
            'dashboard.agenda.show',
            compact('agenda')
        );
    }

    /**
     * Form edit agenda.
     */
    public function edit(Agenda $agenda)
    {
        $agenda->load('documentations');

        return view('dashboard.agenda.edit', [
            'agenda' => $agenda,
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Memperbarui agenda.
     */
    public function update(Request $request, Agenda $agenda)
    {
        $data = $this->validated($request, $agenda);

        $uploadedPaths = [];
        $oldPosterPath = $agenda->poster_path;

        try {
            // Upload poster baru jika tersedia.
            if ($request->hasFile('poster')) {
                $posterPath = $request->file('poster')
                    ->store('agendas/posters', 'public');

                $uploadedPaths[] = $posterPath;
                $data['poster_path'] = $posterPath;
            }

            unset(
                $data['poster'],
                $data['documentations']
            );

            // Upload dokumentasi tambahan.
            $documentationPaths = $this->uploadDocumentations(
                $request,
                $uploadedPaths
            );

            // Perbarui data dan dokumentasi dalam transaksi.
            DB::transaction(function () use (
                $agenda,
                $data,
                $documentationPaths
            ) {
                $agenda->update($data);

                // Dokumentasi lama tetap dipertahankan.
                foreach ($documentationPaths as $path) {
                    $agenda->documentations()->create([
                        'file_path' => $path,
                    ]);
                }
            });

        } catch (Throwable $e) {
            // Jika gagal, hapus file yang baru diunggah.
            $this->deleteStoredFiles($uploadedPaths);

            throw $e;
        }

        // Poster lama baru dihapus setelah database berhasil.
        if (
            $request->hasFile('poster') &&
            $oldPosterPath &&
            $oldPosterPath !== $agenda->poster_path
        ) {
            Storage::disk('public')->delete($oldPosterPath);
        }

        return redirect()
            ->route('dashboard.admin-cabang.agenda.show', $agenda)
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    /**
     * Menghapus agenda.
     */
    public function destroy(Agenda $agenda)
    {
        // Ambil daftar file sebelum data dihapus.
        $filePaths = [];

        if ($agenda->poster_path) {
            $filePaths[] = $agenda->poster_path;
        }

        $agenda->load('documentations');

        foreach ($agenda->documentations as $doc) {
            if ($doc->file_path) {
                $filePaths[] = $doc->file_path;
            }
        }

        // Hapus data database terlebih dahulu.
        // Relasi dokumentasi mengikuti cascade pada database.
        DB::transaction(function () use ($agenda) {
            $agenda->delete();
        });

        // Setelah database berhasil, bersihkan file.
        $this->deleteStoredFiles($filePaths);

        return redirect()
            ->route('dashboard.admin-cabang.agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }

    /**
     * Menampilkan kalender kegiatan.
     */
    public function calendar(Request $request)
    {
        $month = $request->query(
            'month',
            now()->format('Y-m')
        );

        // Pastikan format bulan benar dan valid.
        try {
            $date = Carbon::createFromFormat('!Y-m', $month);

            if (
                !$date ||
                $date->format('Y-m') !== $month
            ) {
                $date = now()->startOfMonth();
            }
        } catch (Throwable $e) {
            $date = now()->startOfMonth();
        }

        $date->startOfMonth();

        // Hanya agenda terbit yang tampil di kalender.
        $agendas = Agenda::visibleOnCalendar()
            ->whereBetween('start_date', [
                $date->copy()->startOfMonth()->toDateString(),
                $date->copy()->endOfMonth()->toDateString(),
            ])
            ->orderBy('start_time')
            ->get()
            ->groupBy(function ($item) {
                return $item->start_date->format('Y-m-d');
            });

        return view(
            'dashboard.agenda.calendar',
            compact('date', 'agendas')
        );
    }

    /**
     * Validasi data agenda.
     */
    private function validated(
        Request $request,
        ?Agenda $agenda = null
    ): array {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:200',
            ],

            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'category' => [
                'required',
                Rule::in(self::CATEGORIES),
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],

            'location' => [
                'required',
                'string',
                'max:2000',
            ],

            'person_in_charge' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'status' => [
                'required',
                Rule::in(self::STATUSES),
            ],

            'documentations' => [
                'nullable',
                'array',
                'max:10',
            ],

            'documentations.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:10240',
            ],
        ]);
    }

    /**
     * Upload dokumentasi agenda.
     *
     * File yang berhasil diunggah dicatat
     * agar dapat dibersihkan jika transaksi gagal.
     */
    private function uploadDocumentations(
        Request $request,
        array &$uploadedPaths
    ): array {
        $paths = [];

        foreach ($request->file('documentations', []) as $file) {
            $path = $file->store(
                'agendas/documentations',
                'public'
            );

            $paths[] = $path;
            $uploadedPaths[] = $path;
        }

        return $paths;
    }

    /**
     * Menghapus file dari storage.
     */
    private function deleteStoredFiles(array $paths): void
    {
        $paths = array_values(array_unique(array_filter($paths)));

        if (empty($paths)) {
            return;
        }

        Storage::disk('public')->delete($paths);
    }
}
