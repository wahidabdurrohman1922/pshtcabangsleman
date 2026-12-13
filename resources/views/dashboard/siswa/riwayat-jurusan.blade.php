
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Riwayat Jurusan - SIMASHTER</title>

<style>
:root {
    --bg:#0d1018;
    --panel:#151923;
    --panel2:#202633;
    --line:#303746;
    --text:#f1f5f9;
    --muted:#9ca8b8;
    --yellow:#facc15;
    --green:#4ade80;
    --pink:#fb7185;
    --blue:#60a5fa;
}
*{box-sizing:border-box}
body{
    margin:0;padding:18px;background:var(--bg);
    color:var(--text);font-family:Arial,sans-serif;font-size:13px
}
button,input,select,textarea{font:inherit}
.page{max-width:1450px;margin:auto}
.header{
    display:flex;align-items:center;justify-content:space-between;
    gap:12px;margin-bottom:18px
}
.brand{display:flex;align-items:center;gap:12px}
.brand-icon{
    width:46px;height:46px;display:grid;place-items:center;
    border-radius:12px;background:#202632;border:1px solid var(--line);
    font-size:23px
}
h1{margin:0 0 5px;font-size:22px;font-weight:800}
.subtitle{color:var(--muted);font-size:11px}
.role{
    padding:10px 13px;border:1px solid #725c16;border-radius:9px;
    color:var(--yellow);font-size:10px;font-weight:800;letter-spacing:1px
}
.kpis{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));
    gap:12px;margin-bottom:14px
}
.kpi{
    --accent:var(--yellow);position:relative;isolation:isolate;
    overflow:hidden;min-height:90px;padding:15px;
    border:1px solid var(--line);border-left:4px solid var(--accent);
    border-radius:12px;background:linear-gradient(120deg,#202632,#151923 75%);
    animation:enter .5s ease both;transition:.3s ease
}
.kpi:nth-child(2){--accent:var(--green);animation-delay:.1s}
.kpi:nth-child(3){--accent:var(--pink);animation-delay:.2s}
.kpi:after{
    content:"";position:absolute;z-index:-1;width:130px;height:130px;
    top:-65px;right:-35px;border-radius:50%;
    background:var(--accent);opacity:.12;transition:.4s
}
.kpi:hover{
    transform:translateY(-4px);border-color:var(--accent);
    box-shadow:0 10px 25px #0005
}
.kpi:hover:after{transform:scale(1.2)}
.kpi-label{color:#c4cbd6;font-size:10px;font-weight:800;letter-spacing:.8px}
.kpi strong{display:block;margin-top:7px;color:var(--accent);font-size:27px}
.section{
    margin-top:14px;padding:15px;background:var(--panel);
    border:1px solid var(--line);border-radius:12px
}
.heading{
    display:flex;justify-content:space-between;align-items:center;
    gap:10px;margin-bottom:13px
}
.heading h2{margin:0;font-size:15px;font-weight:800}
.muted{color:var(--muted);font-size:10px}
.filters{
    display:grid;grid-template-columns:2fr repeat(3,minmax(120px,1fr));
    gap:8px;margin-bottom:13px
}
.control{
    width:100%;min-width:0;height:39px;padding:0 11px;
    color:var(--text);background:#0e121a;border:1px solid #394253;
    border-radius:8px;outline:none
}
textarea.control{height:75px;padding:10px;resize:vertical}
.control:focus{border-color:var(--yellow)}
.btn{
    display:inline-flex;justify-content:center;align-items:center;
    gap:6px;min-height:32px;padding:7px 11px;color:white;
    background:#303949;border:1px solid #485366;border-radius:7px;
    cursor:pointer;text-decoration:none;font-size:10px;font-weight:800
}
.btn-yellow{background:#594715;color:var(--yellow);border-color:#92731e}
.btn-green{background:#16452c;color:var(--green);border-color:#277a4b}
.table-wrap{
    width:100%;overflow-x:auto;border:1px solid var(--line);
    border-radius:9px
}
table{width:100%;min-width:780px;border-collapse:collapse;text-align:left}
thead{background:var(--panel2)}
th{
    padding:12px 10px;color:var(--yellow);font-size:9px;
    letter-spacing:.5px;white-space:nowrap
}
td{padding:11px 10px;border-top:1px solid var(--line);font-size:11px}
tbody tr:hover{background:#202633}
.primary{font-weight:800}
.secondary{display:block;margin-top:4px;color:var(--muted);font-size:10px}
.badge{
    display:inline-block;padding:5px 8px;border-radius:20px;
    font-size:9px;font-weight:900
}
.badge-green{color:var(--green);background:#16452c}
.badge-yellow{color:var(--yellow);background:#594715}
.badge-gray{color:#cbd5e1;background:#303949}
.empty{padding:25px;color:var(--muted);text-align:center}
.pagination{
    display:flex;justify-content:space-between;align-items:center;
    gap:10px;flex-wrap:wrap;margin-top:13px
}
.alert{
    margin-bottom:12px;padding:11px 13px;border:1px solid #287449;
    background:#143323;color:#86efac;border-radius:8px
}
.alert-error{border-color:#87384a;background:#381c25;color:#fda4af}
.modal{
    display:none;position:fixed;inset:0;z-index:20;
    background:#000a;align-items:center;justify-content:center;padding:15px
}
.modal.show{display:flex}
.modal-card{
    width:min(520px,100%);max-height:90vh;overflow-y:auto;
    padding:20px;background:#151923;border:1px solid var(--line);
    border-radius:14px;box-shadow:0 20px 60px #0009
}
.modal-head{
    display:flex;justify-content:space-between;align-items:center;
    margin-bottom:16px
}
.modal-head h2{margin:0;font-size:17px}
.close{
    border:0;background:#303949;color:white;border-radius:7px;
    width:32px;height:32px;cursor:pointer
}
.form-group{margin-bottom:13px}
.form-group label{
    display:block;margin-bottom:6px;font-size:11px;font-weight:700
}
.form-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:15px}
@keyframes enter{
    from{opacity:0;transform:translateY(13px)}
    to{opacity:1;transform:translateY(0)}
}
@media(max-width:850px){
    .filters{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:600px){
    body{padding:11px}
    h1{font-size:18px}
    .kpis{grid-template-columns:1fr}
    .header{align-items:flex-start}
    .role{display:none}
}
@media(prefers-reduced-motion:reduce){
    *,*:before,*:after{animation:none!important;transition:none!important}
}
</style>
</head>

<body>
<div class="page">

    <header class="header">
        <div class="brand">
            <div class="brand-icon">📚</div>
            <div>
                <h1>Riwayat Jurusan Siswa</h1>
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
            <div class="kpi-label">SUDAH MEMILIKI JURUSAN</div>
            <strong>{{ number_format($studentsWithJurusan) }}</strong>
        </div>
        <div class="kpi">
            <div class="kpi-label">BELUM MEMILIKI RIWAYAT JURUSAN</div>
            <strong>{{ number_format($studentsWithoutJurusan) }}</strong>
        </div>
    </section>

    <section class="section">
        <div class="heading">
            <div>
                <h2>Filter dan Pencarian</h2>
                <div class="muted">Cari siswa berdasarkan nama, NIS, wilayah, dan jurusan.</div>
            </div>
            <a class="btn" href="{{ route('dashboard.admin-cabang.siswa.jurusan-history.index') }}">
                Reset
            </a>
        </div>

        <form method="GET"
              action="{{ route('dashboard.admin-cabang.siswa.jurusan-history.index') }}"
              class="filters" id="filterForm">

            <input class="control" type="search" name="search"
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

            <select class="control" name="jurusan_id">
                <option value="">Semua Jurusan</option>
                @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}"
                        @selected((string)request('jurusan_id') === (string)$jurusan->id)>
                        {{ $jurusan->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </section>

    <section class="section">
        <div class="heading">
            <div>
                <h2>Daftar Jurusan Siswa</h2>
                <div class="muted">Jurusan yang berlaku ditentukan dari riwayat terbaru.</div>
            </div>
            <span class="badge badge-green">{{ $students->total() }} DATA</span>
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
                        <th>JURUSAN SAAT INI</th>
                        <th>TANGGAL EFEKTIF</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $student)
                        @php
                            $currentHistory = $student->jurusanHistories->first();
                        @endphp

                        <tr>
                            <td>{{ $students->firstItem() + $index }}</td>
                            <td>
                                <span class="primary">{{ $student->full_name }}</span>
                                <span class="secondary">
                                    {{ $student->gender === 'MALE' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td>{{ $student->nis ?: '-' }}</td>
                            <td>{{ $student->organizationalUnit?->unit_name ?? '-' }}</td>
                            <td>{{ $student->rayon?->rayon_name ?? '-' }}</td>
                            <td>
                                @if($currentHistory?->jurusan)
                                    <span class="badge badge-green">
                                        {{ $currentHistory->jurusan->name }}
                                    </span>
                                @else
                                    <span class="badge badge-yellow">Belum ditetapkan</span>
                                @endif
                            </td>
                            <td>
                                {{ $currentHistory?->effective_date?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td>
                                <button type="button" class="btn btn-yellow"
                                    onclick="openJurusanModal(
                                        {{ $student->id }},
                                        @js($student->full_name),
                                        {{ $currentHistory?->jurusan_id ?? 'null' }}
                                    )">
                                    + Jurusan
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Tidak ada data siswa yang sesuai.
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
        <div class="heading">
            <div>
                <h2>Riwayat Perubahan Jurusan</h2>
                <div class="muted">Catatan historis tidak dihapus ketika jurusan siswa berubah.</div>
            </div>
            <span class="badge badge-green">{{ $totalHistories }} RIWAYAT</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA SISWA</th>
                        <th>NIS</th>
                        <th>JURUSAN</th>
                        <th>TANGGAL EFEKTIF</th>
                        <th>DIUBAH OLEH</th>
                        <th>CATATAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $index => $history)
                        <tr>
                            <td>{{ $histories->firstItem() + $index }}</td>
                            <td>{{ $history->student?->full_name ?? '-' }}</td>
                            <td>{{ $history->student?->nis ?? '-' }}</td>
                            <td>
                                <span class="badge badge-green">
                                    {{ $history->jurusan?->name ?? '-' }}
                                </span>
                            </td>
                            <td>{{ $history->effective_date?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $history->changer?->name ?? '-' }}</td>
                            <td>{{ $history->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada riwayat jurusan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span class="muted">{{ $histories->total() }} riwayat tercatat</span>
            {{ $histories->links() }}
        </div>
    </section>
</div>

<div class="modal" id="jurusanModal">
    <div class="modal-card">
        <div class="modal-head">
            <h2>Penetapan / Perubahan Jurusan</h2>
            <button type="button" class="close" onclick="closeJurusanModal()">×</button>
        </div>

        <form method="POST" id="jurusanForm">
            @csrf

            <div class="form-group">
                <label>Nama Siswa</label>
                <input class="control" id="studentName" readonly>
            </div>

            <div class="form-group">
                <label>Jurusan Baru</label>
                <select class="control" name="jurusan_id" id="jurusanSelect" required>
                    <option value="">Pilih Jurusan</option>
                    @foreach($jurusans->where('is_active', true) as $jurusan)
                        <option value="{{ $jurusan->id }}">{{ $jurusan->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Efektif</label>
                <input class="control" type="date" name="effective_date"
                       value="{{ now()->toDateString() }}" required>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea class="control" name="notes"
                          placeholder="Tuliskan alasan atau keterangan perubahan jurusan..."></textarea>
            </div>

            <div class="form-actions">
                <button type="button" class="btn" onclick="closeJurusanModal()">Batal</button>
                <button type="submit" class="btn btn-yellow">Simpan Riwayat</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const form = document.getElementById('filterForm');
    if (!form) return;

    let timer;

    form.querySelectorAll('select').forEach(select => {
        select.addEventListener('change', () => form.submit());
    });

    form.querySelector('[name="search"]')?.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => form.submit(), 450);
    });
})();

function openJurusanModal(studentId, studentName, currentJurusanId) {
    const form = document.getElementById('jurusanForm');

    form.action =
        @js(url('/dashboard/admin-cabang/siswa')) +
        '/' + studentId +
        '/riwayat-jurusan';

    document.getElementById('studentName').value = studentName;

    const select = document.getElementById('jurusanSelect');
    select.value = '';

    if (currentJurusanId) {
        const currentOption = select.querySelector(
            'option[value="' + currentJurusanId + '"]'
        );

        if (currentOption) {
            currentOption.disabled = true;
        }
    }

    document.getElementById('jurusanModal').classList.add('show');
}

function closeJurusanModal() {
    document.getElementById('jurusanModal').classList.remove('show');

    document.querySelectorAll('#jurusanSelect option').forEach(option => {
        option.disabled = false;
    });
}

document.getElementById('jurusanModal').addEventListener('click', event => {
    if (event.target.id === 'jurusanModal') {
        closeJurusanModal();
    }
});
</script>

</body>
</html>