
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Tingkatan Sabuk - SIMASHTER</title>

<style>
:root {
    --bg: #0d1018;
    --panel: #151923;
    --panel2: #1d2330;
    --line: #303746;
    --text: #f1f5f9;
    --muted: #9ca8b8;
    --yellow: #facc15;
    --green: #4ade80;
    --pink: #fb7185;
    --purple: #a78bfa;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 18px;
    background: var(--bg);
    color: var(--text);
    font-family: Arial, sans-serif;
    font-size: 13px;
}

button, input, select, textarea {
    font: inherit;
}

.page {
    max-width: 1450px;
    margin: auto;
}

.header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 18px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-icon {
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: #202632;
    border: 1px solid var(--line);
    font-size: 23px;
}

h1 {
    margin: 0 0 5px;
    font-size: 22px;
    font-weight: 800;
}

.subtitle {
    color: var(--muted);
    font-size: 11px;
}

.role {
    padding: 10px 13px;
    border: 1px solid #725c16;
    border-radius: 9px;
    color: var(--yellow);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.kpis {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 15px;
}

.kpi {
    --accent: var(--yellow);
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 90px;
    padding: 15px;
    border: 1px solid var(--line);
    border-left: 4px solid var(--accent);
    border-radius: 12px;
    background: linear-gradient(120deg, #202632, #151923 75%);
    animation: enter .5s ease both;
    transition: .3s ease;
}

.kpi:nth-child(2) {
    --accent: var(--green);
    animation-delay: .1s;
}

.kpi:nth-child(3) {
    --accent: var(--pink);
    animation-delay: .2s;
}

.kpi::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 130px;
    height: 130px;
    top: -65px;
    right: -35px;
    border-radius: 50%;
    background: var(--accent);
    opacity: .12;
    transition: .4s ease;
}

.kpi:hover {
    transform: translateY(-4px);
    border-color: var(--accent);
    box-shadow: 0 10px 25px #0005;
}

.kpi:hover::after {
    transform: scale(1.2);
}

.kpi-label {
    color: #c4cbd6;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .8px;
}

.kpi strong {
    display: block;
    margin-top: 7px;
    color: var(--accent);
    font-size: 27px;
    font-weight: 900;
}

.level-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 11px;
    margin-bottom: 15px;
}

.level-card {
    padding: 14px;
    background: var(--panel);
    border: 1px solid var(--line);
    border-radius: 11px;
    transition: .25s ease;
}

.level-card:hover {
    transform: translateY(-3px);
    border-color: #64748b;
}

.level-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.level-name {
    display: flex;
    align-items: center;
    gap: 9px;
    font-weight: 800;
}

.belt {
    width: 17px;
    height: 30px;
    border-radius: 5px;
    border: 1px solid #64748b;
}

.belt.polos { background: #f1f5f9; }
.belt.jambon { background: #ec8cae; }
.belt.hijau { background: #22c55e; }
.belt.putih { background: #fff; }

.level-count {
    margin-top: 12px;
    font-size: 25px;
    font-weight: 900;
}

.level-meta {
    margin-top: 4px;
    color: var(--muted);
    font-size: 10px;
}

.section {
    margin-top: 14px;
    padding: 15px;
    background: var(--panel);
    border: 1px solid var(--line);
    border-radius: 12px;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 13px;
}

.section-heading h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
}

.muted {
    color: var(--muted);
    font-size: 10px;
}

.filters {
    display: grid;
    grid-template-columns: 2fr repeat(4, minmax(120px, 1fr));
    gap: 8px;
    margin-bottom: 13px;
}

.control {
    width: 100%;
    min-width: 0;
    height: 39px;
    padding: 0 11px;
    color: var(--text);
    background: #0e121a;
    border: 1px solid #394253;
    border-radius: 8px;
    outline: none;
}

.control:focus {
    border-color: var(--yellow);
}

.btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    min-height: 31px;
    padding: 7px 10px;
    color: white;
    background: #303949;
    border: 1px solid #485366;
    border-radius: 7px;
    cursor: pointer;
    text-decoration: none;
    font-size: 10px;
    font-weight: 800;
}

.btn:hover {
    filter: brightness(1.2);
}

.btn-warning {
    background: #594715;
    color: #facc15;
    border-color: #92731e;
}

.btn-success {
    background: #16452c;
    color: #4ade80;
    border-color: #277a4b;
}

.btn-danger {
    background: #4c202a;
    color: #fb7185;
    border-color: #803345;
}

.table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--line);
    border-radius: 9px;
}

table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
    text-align: left;
}

thead {
    background: #202633;
}

th {
    padding: 12px 10px;
    color: var(--yellow);
    font-size: 9px;
    letter-spacing: .5px;
    white-space: nowrap;
}

td {
    padding: 11px 10px;
    border-top: 1px solid var(--line);
    font-size: 11px;
    vertical-align: middle;
}

tbody tr:hover {
    background: #202633;
}

.primary {
    font-weight: 800;
}

.secondary {
    display: block;
    margin-top: 4px;
    color: var(--muted);
    font-size: 10px;
}

.badge {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 900;
}

.badge-active {
    color: #4ade80;
    background: #16452c;
}

.badge-pending {
    color: #facc15;
    background: #594715;
}

.badge-inactive {
    color: #fb7185;
    background: #4c202a;
}

.requirements {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}

.requirement {
    padding: 13px;
    border: 1px solid var(--line);
    background: #1a202b;
    border-radius: 9px;
}

.requirement h3 {
    margin: 0 0 9px;
    font-size: 12px;
}

.requirement p {
    margin: 0;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.6;
}

.pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 13px;
}

.pagination nav {
    display: flex;
    gap: 5px;
}

.pagination a,
.pagination span {
    padding: 7px 9px;
    color: var(--text);
    background: #252d3b;
    border: 1px solid var(--line);
    border-radius: 6px;
    text-decoration: none;
    font-size: 10px;
}

.pagination .active span {
    background: #665217;
    color: var(--yellow);
}

.alert {
    margin-bottom: 12px;
    padding: 11px 13px;
    border: 1px solid #287449;
    background: #143323;
    color: #86efac;
    border-radius: 8px;
}

.alert-error {
    border-color: #87384a;
    background: #381c25;
    color: #fda4af;
}

.empty {
    padding: 25px;
    color: var(--muted);
    text-align: center;
}

@keyframes enter {
    from { opacity: 0; transform: translateY(13px); }
    to { opacity: 1; transform: translateY(0); }
}

@media(max-width: 850px) {
    .filters {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .requirements {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    body { padding: 11px; }
    h1 { font-size: 18px; }
    .kpis { grid-template-columns: 1fr; }
    .level-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .header { align-items: flex-start; }
    .role { display: none; }
}

@media(prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>
</head>

<body>
<div class="page">

    <header class="header">
        <div class="brand">
            <div class="brand-icon">🥋</div>
            <div>
                <h1>Manajemen Tingkatan Sabuk</h1>
                <div class="subtitle">
                    Sistem Informasi Manajemen SH Terate · PSHT Cabang Sleman
                </div>
            </div>
        </div>
        <div class="role">ADMIN CABANG</div>
    </header>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="kpis">
        <div class="kpi">
            <div class="kpi-label">TOTAL SELURUH SISWA</div>
            <strong>{{ number_format($totalStudents) }}</strong>
        </div>
        <div class="kpi">
            <div class="kpi-label">SISWA AKTIF</div>
            <strong>{{ number_format($totalActive) }}</strong>
        </div>
        <div class="kpi">
            <div class="kpi-label">MENUNGGU PERSETUJUAN</div>
            <strong>{{ number_format($totalPending) }}</strong>
        </div>
    </section>

    <section class="level-grid">
        @foreach($levels as $level)
            @php
                $beltClass = match(mb_strtolower(trim($level->level_name))) {
                    'polos' => 'polos',
                    'jambon' => 'jambon',
                    'hijau' => 'hijau',
                    'putih' => 'putih',
                    default => 'polos',
                };
            @endphp

            <article class="level-card">
                <div class="level-top">
                    <div class="level-name">
                        <span class="belt {{ $beltClass }}"></span>
                        {{ $level->level_name }}
                    </div>

                    @if($level->is_active)
                        <span class="badge badge-active">AKTIF</span>
                    @else
                        <span class="badge badge-inactive">NONAKTIF</span>
                    @endif
                </div>

                <div class="level-count">
                    {{ number_format($level->active_students_count) }}
                </div>

                <div class="level-meta">Siswa aktif</div>

                <form method="POST"
                      action="{{ route('dashboard.admin-cabang.siswa.levels.status', $level->id) }}"
                      style="margin-top:12px"
                      onsubmit="return confirm('Yakin ingin mengubah status tingkatan ini?')">
                    @csrf
                    @method('PATCH')

                    <button class="btn {{ $level->is_active ? 'btn-danger' : 'btn-success' }}"
                            type="submit">
                        {{ $level->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
            </article>
        @endforeach
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <h2>Filter dan Pencarian Siswa</h2>
                <div class="muted">Cari siswa berdasarkan nama, NIS, dan wilayah.</div>
            </div>
            <a href="{{ route('dashboard.admin-cabang.siswa.levels.index') }}"
               class="btn">Reset</a>
        </div>

        <form method="GET"
              action="{{ route('dashboard.admin-cabang.siswa.levels.index') }}"
              class="filters"
              id="filterForm">

            <input class="control"
                   type="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama siswa atau NIS...">

            <select class="control" name="unit_id">
                <option value="">Semua Ranting / Komisariat</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}"
                        @selected((string)request('unit_id') === (string)$unit->id)>
                        {{ $unit->unit_name }}
                    </option>
                @endforeach
            </select>

            <select class="control" name="rayon_id">
                <option value="">Semua Rayon</option>
                @foreach($rayons as $rayon)
                    <option value="{{ $rayon->id }}"
                        @selected((string)request('rayon_id') === (string)$rayon->id)>
                        {{ $rayon->rayon_name }}
                    </option>
                @endforeach
            </select>

            <select class="control" name="level_id">
                <option value="">Semua Tingkatan</option>
                @foreach($levels as $level)
                    <option value="{{ $level->id }}"
                        @selected((string)request('level_id') === (string)$level->id)>
                        {{ $level->level_name }}
                    </option>
                @endforeach
            </select>

            <select class="control" name="status">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </form>

        <script>
        (() => {
            const form = document.getElementById('filterForm');
            if (!form) return;

            let timer;

            form.querySelectorAll('select').forEach(select => {
                select.addEventListener('change', () => form.submit());
            });

            const search = form.querySelector('[name="search"]');
            search?.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => form.submit(), 450);
            });
        })();
        </script>
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <h2>Daftar Siswa Berdasarkan Tingkatan</h2>
                <div class="muted">
                    Maksimal 10 siswa per halaman.
                </div>
            </div>
            <span class="badge badge-active">
                {{ $students->total() }} DATA
            </span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>IDENTITAS SISWA</th>
                        <th>NIS</th>
                        <th>RANTING / KOMISARIAT</th>
                        <th>RAYON</th>
                        <th>TINGKATAN</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $student)
                        <tr>
                            <td>{{ $students->firstItem() + $index }}</td>

                            <td>
                                <span class="primary">{{ $student->full_name }}</span>
                                <span class="secondary">{{ $student->gender === 'MALE' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </td>

                            <td>{{ $student->nis ?: '-' }}</td>

                            <td>{{ $student->organizationalUnit?->unit_name ?? '-' }}</td>

                            <td>{{ $student->rayon?->rayon_name ?? '-' }}</td>

                            <td>
                                <span class="badge badge-active">
                                    {{ $student->currentLevel?->level_name ?? 'Belum ditentukan' }}
                                </span>
                            </td>

                            <td>
                                @if($student->status === 'active')
                                    <span class="badge badge-active">AKTIF</span>
                                @elseif($student->status === 'pending')
                                    <span class="badge badge-pending">PENDING</span>
                                @else
                                    <span class="badge badge-inactive">NONAKTIF</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Tidak ada data siswa yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span class="muted">
                Menampilkan {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }}
                dari {{ $students->total() }} siswa
            </span>
            {{ $students->links() }}
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <h2>Riwayat Kenaikan Tingkat</h2>
                <div class="muted">
                    Riwayat persetujuan dan perubahan tingkat yang sudah tercatat.
                </div>
            </div>
            <span class="badge badge-active">
                {{ $histories->total() }} RIWAYAT
            </span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA SISWA</th>
                        <th>NIS</th>
                        <th>TINGKATAN</th>
                        <th>TANGGAL EFEKTIF</th>
                        <th>DISETUJUI OLEH</th>
                        <th>CATATAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $index => $history)
                        <tr>
                            <td>{{ $histories->firstItem() + $index }}</td>
                            <td>{{ $history->student?->full_name ?? '-' }}</td>
                            <td>{{ $history->student?->nis ?? '-' }}</td>
                            <td>{{ $history->level?->level_name ?? '-' }}</td>
                            <td>
                                {{ $history->effective_date?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td>{{ $history->approver?->name ?? '-' }}</td>
                            <td>{{ $history->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada riwayat kenaikan tingkat yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span class="muted">
                {{ $histories->total() }} riwayat tercatat
            </span>
            {{ $histories->links() }}
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <h2>Uraian Syarat Kenaikan Tingkat</h2>
                <div class="muted">
                    Informasi formalitas. Bukan validasi otomatis sistem.
                </div>
            </div>
            <span class="badge badge-pending">INFORMASI</span>
        </div>

        <div class="requirements">
            <article class="requirement">
                <h3>Polos → Jambon</h3>
                <p>
                    Uraian persyaratan kenaikan tingkat pertama.
                    Ketentuan dan materi mengikuti kebijakan organisasi.
                </p>
            </article>

            <article class="requirement">
                <h3>Jambon → Hijau</h3>
                <p>
                    Uraian persyaratan kenaikan tingkat kedua.
                    Ketentuan dan materi mengikuti kebijakan organisasi.
                </p>
            </article>

            <article class="requirement">
                <h3>Hijau → Putih</h3>
                <p>
                    Uraian persyaratan kenaikan tingkat ketiga.
                    Penetapan tingkat Putih mengikuti kewenangan Admin Cabang.
                </p>
            </article>
        </div>
    </section>

    <footer style="text-align:center;padding:25px 5px;color:#788497;font-size:10px">
        © {{ date('Y') }} SIMASHTER · Sistem Informasi Manajemen SH Terate
    </footer>

</div>
</body>
</html>