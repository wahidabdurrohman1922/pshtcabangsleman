<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Data Siswa | SIMASHTER</title>
    <style>
        :root{--bg:#0b0d12;--panel:#141720;--line:#282d39;--muted:#929aaa;--text:#f4f6fa;--yellow:#f4c430;--pink:#ec4899;--green:#22c55e;--white:#f8fafc}
        *{box-sizing:border-box}html{min-height:100%;background:var(--bg)}body{margin:0;background:var(--bg);color:var(--text);font:13px/1.5 Inter,Arial,sans-serif}
        .container{width:min(100%,1500px);margin:auto;padding:16px 18px 22px}.heading{display:flex;justify-content:flex-start;align-items:center;gap:12px;margin:0 0 12px}.heading-brand{display:flex;align-items:center;gap:12px;min-width:0}.heading-logo{width:48px;height:48px;flex:0 0 48px;object-fit:contain;border-radius:9px;background:rgba(255,255,255,.06);padding:3px}.heading h1{font-size:21px;line-height:1.2;margin:0 0 4px;font-weight:800}.heading p{color:var(--muted);font-size:11px;margin:0}.button{display:inline-flex;align-items:center;justify-content:center;gap:7px;border:0;border-radius:8px;padding:9px 13px;background:var(--yellow);color:#171717;font-weight:800;text-decoration:none;cursor:pointer;white-space:nowrap}.button:hover{filter:brightness(1.08)}
        .top-tools{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:stretch;gap:12px;margin-bottom:13px}.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin:0}.stat{position:relative;min-height:76px;overflow:hidden;border-radius:11px;padding:11px 13px;background:#151821;border:1px solid rgba(255,255,255,.08);box-shadow:0 8px 22px rgba(0,0,0,.16)}.stat:before{content:"";position:absolute;left:0;top:0;bottom:0;width:5px;background:var(--accent)}.stat:after{content:"";position:absolute;width:110px;height:110px;right:-38px;top:-45px;border-radius:50%;background:var(--accent);opacity:.10}.stat small{display:block;color:#c5cad4;font-weight:700;font-size:11px;letter-spacing:.35px}.stat h2{position:relative;z-index:1;margin:5px 0 0;font-size:23px;line-height:1;font-weight:900;color:var(--accent)}.stat{transition:transform .28s ease,box-shadow .28s ease,border-color .28s ease}.stat:before{z-index:0}.stat:hover{transform:translateY(-4px);border-color:color-mix(in srgb,var(--accent) 65%,white);box-shadow:0 0 0 1px color-mix(in srgb,var(--accent) 25%,transparent),0 0 22px color-mix(in srgb,var(--accent) 25%,transparent),0 14px 30px rgba(0,0,0,.32)}.stat:after{transition:transform .45s ease,opacity .35s ease}.stat:hover:after{transform:scale(1.65);opacity:.2}.stat.black{--accent:#f8fafc;background:linear-gradient(135deg,#090a0e,#222631)}.stat.pink{--accent:#f472b6;background:linear-gradient(135deg,#321426,#17131e)}.stat.green{--accent:#4ade80;background:linear-gradient(135deg,#102b20,#171c20)}
        .top-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap}.top-actions .button{height:38px}.panel{background:var(--panel);border:1px solid var(--line);border-radius:11px;padding:15px;margin-bottom:13px}.panel-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px}.panel-title{font-size:14px;font-weight:800;margin:0}.filters{display:grid;grid-template-columns:minmax(180px,2fr) repeat(4,minmax(105px,1fr));gap:8px}input,select{width:100%;height:37px;padding:8px 10px;background:#0c0f15;border:1px solid #343a47;border-radius:7px;color:#f4f6fa;outline:none;font:inherit}input:focus,select:focus{border-color:var(--yellow)}select option{background:#141720}.filter-actions{display:none}.secondary{background:#303644;color:#f3f4f6}.table-wrap{width:100%;max-width:100%;overflow:hidden;border:1px solid var(--line);border-radius:8px}table{width:100%;max-width:100%;table-layout:fixed;border-collapse:collapse}th,td{padding:6px 5px;text-align:left;border-bottom:1px solid #292e39;font-size:9.5px;line-height:1.35;vertical-align:middle;overflow-wrap:anywhere;word-break:normal}table th:nth-child(1),table td:nth-child(1){width:4%}table th:nth-child(2),table td:nth-child(2){width:6%}table th:nth-child(3),table td:nth-child(3){width:15%}table th:nth-child(4),table td:nth-child(4){width:9%}table th:nth-child(5),table td:nth-child(5){width:14%}table th:nth-child(6),table td:nth-child(6){width:10%}table th:nth-child(7),table td:nth-child(7){width:8%}table th:nth-child(8),table td:nth-child(8){width:10%}table th:nth-child(9),table td:nth-child(9){width:8%}table th:nth-child(10),table td:nth-child(10){width:16%}table th{padding:7px 5px;font-size:9px;letter-spacing:.25px}table td{padding-top:5px;padding-bottom:5px}.actions{gap:2px}.icon-btn{width:23px;height:23px;flex:0 0 23px;border-radius:6px}.icon-btn svg{width:13px;height:13px}th{background:#202532;color:#f5cb3c;font-size:10px;text-transform:uppercase;letter-spacing:.45px;white-space:nowrap}tbody tr:hover{background:#1b202b}tbody tr:last-child td{border-bottom:0}.student-photo{width:34px;height:34px;object-fit:cover;border-radius:9px;border:1px solid #414858;cursor:zoom-in;background:#242a35}.photo-empty{width:38px;height:38px;border-radius:9px;background:#252b37;color:#9ca3af;display:grid;place-items:center}.name{font-weight:800;color:#fff}.sub{display:block;color:#929aaa;font-size:10px}.badge{display:inline-flex;padding:4px 8px;border-radius:20px;font-size:10px;font-weight:800}.badge-active{background:#123823;color:#86efac}.badge-pending{background:#3b2c0d;color:#fcd34d}.badge-inactive{background:#3a2025;color:#fda4af}.actions{display:flex;align-items:center;justify-content:center;gap:4px;white-space:nowrap}.icon-btn{width:27px;height:27px;flex:0 0 27px;display:inline-grid;place-items:center;border-radius:7px;border:1px solid #3b4351;background:#242a36;color:#e5e7eb;cursor:pointer;text-decoration:none}.icon-btn svg{width:15px;height:15px}.icon-btn.edit:hover{color:#facc15;border-color:#a78318}.icon-btn.status:hover{color:#4ade80;border-color:#27834b}.icon-btn.delete:hover{color:#fb7185;border-color:#a83d50}.empty{text-align:center!important;color:var(--muted);padding:30px!important}.pagination{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:13px;color:var(--muted);font-size:11px}.pagination nav{display:flex;align-items:center;gap:5px}.pagination nav a,.pagination nav span{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:29px;padding:0 9px;border:1px solid #353c49;border-radius:6px;color:#e5e7eb;text-decoration:none;background:#202532}.pagination nav span[aria-current="page"] span{background:#f4c430;color:#171717;border-color:#f4c430;font-weight:900}.pagination nav span[aria-disabled="true"]{opacity:.4}.alert{padding:10px 12px;border-radius:8px;margin-bottom:12px}.alert-success{background:#102d20;border:1px solid #236a42;color:#86efac}.alert-error{background:#35191e;border:1px solid #8f3442;color:#fda4af}.footer{padding:12px;text-align:center;color:#687181;font-size:10px}
        .loading-screen{position:fixed;inset:0;z-index:200000;display:none;align-items:center;justify-content:center;background:rgba(5,8,14,.78);backdrop-filter:blur(8px);padding:20px}.loading-screen.show{display:flex}.loading-card{width:min(100%,340px);padding:25px 22px;border-radius:17px;text-align:center;background:linear-gradient(145deg,#1c2432,#11151e);border:1px solid #39465a;box-shadow:0 22px 70px rgba(0,0,0,.55),0 0 35px rgba(244,196,48,.08)}.loading-spinner{width:48px;height:48px;margin:0 auto 14px;border-radius:50%;border:4px solid rgba(244,196,48,.18);border-top-color:#f4c430;border-right-color:#f4c430;animation:spin .8s linear infinite}.loading-card strong{display:block;font-size:14px;margin-bottom:5px}.loading-card span{font-size:11px;color:#aeb7c6}@keyframes spin{to{transform:rotate(360deg)}}.photo-modal{position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.78);backdrop-filter:blur(5px);display:none;align-items:center;justify-content:center;padding:20px}.photo-modal.open{display:flex}.photo-modal img{max-width:min(90vw,650px);max-height:85vh;object-fit:contain;border-radius:12px;box-shadow:0 20px 70px #000}.photo-close{position:absolute;top:18px;right:20px;width:38px;height:38px;border:0;border-radius:50%;background:#fff;color:#111;font-size:24px;cursor:pointer}
        .filter-actions{display:flex;justify-content:flex-end;margin-top:10px}.dialog-backdrop{position:fixed;inset:0;z-index:100000;background:rgba(0,0,0,.72);backdrop-filter:blur(5px);display:none;align-items:center;justify-content:center;padding:18px}.dialog-backdrop.open{display:flex}.dialog{width:min(100%,420px);background:#191e29;border:1px solid #3a4352;border-radius:16px;padding:23px;box-shadow:0 25px 80px rgba(0,0,0,.55);text-align:center}.dialog-icon{width:48px;height:48px;border-radius:50%;display:grid;place-items:center;margin:0 auto 12px;background:#332b12;color:#facc15;font-size:22px;font-weight:900}.dialog h3{margin:0 0 7px;font-size:17px}.dialog p{margin:0;color:#aeb7c6;font-size:12px}.dialog-actions{display:flex;justify-content:center;gap:9px;margin-top:20px}.dialog-actions button{min-width:100px;border:0;border-radius:8px;padding:9px 14px;font-weight:800;cursor:pointer}.dialog-cancel{background:#303847;color:#fff}.dialog-confirm{background:#f4c430;color:#171717}.dialog-confirm.danger{background:#e65368;color:#fff}
        @media(max-width:1100px){th:nth-child(7),td:nth-child(7){display:none}th,td{padding:5px 4px;font-size:9px}.icon-btn{width:22px;height:22px;flex-basis:22px}.actions{gap:2px}}@media(max-width:900px){.top-tools{grid-template-columns:1fr}.top-actions{justify-content:flex-start}.filters{grid-template-columns:repeat(2,minmax(0,1fr))}.stats{gap:8px}.stat{padding:10px}.stat small{font-size:9px}}
        @media(max-width:560px){.container{padding:11px}.heading{align-items:flex-start;flex-direction:row}.heading-logo{width:40px;height:40px;flex-basis:40px}.heading h1{font-size:17px}.heading p{font-size:9px}.top-tools{gap:9px}.stats{grid-template-columns:1fr}.stat{min-height:64px}.filters{grid-template-columns:1fr}.panel{padding:10px}th:nth-child(5),td:nth-child(5),th:nth-child(8),td:nth-child(8){display:none}th,td{font-size:8.5px;padding:5px 3px}.student-photo{width:27px;height:27px}.icon-btn{width:21px;height:21px;flex-basis:21px}.icon-btn svg{width:11px;height:11px}}
    
/* POPUP DETAIL SISWA */
.student-detail-modal {
    position: fixed;
    inset: 0;
    z-index: 150000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(0,0,0,.78);
    backdrop-filter: blur(7px);
}

.student-detail-modal.open {
    display: flex;
}

.student-detail-window {
    position: relative;
    width: min(100%, 900px);
    height: min(88vh, 760px);
    overflow: hidden;
    background: #101116;
    border: 1px solid #414958;
    border-radius: 15px;
    box-shadow: 0 25px 80px rgba(0,0,0,.6);
}

.student-detail-header {
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 17px;
    background: #191e29;
    border-bottom: 1px solid #343b49;
}

.student-detail-brand {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.student-detail-brand img {
    width: 38px;
    height: 38px;
    object-fit: contain;
    flex: 0 0 38px;
}

.student-detail-header strong,
.student-detail-header small {
    display: block;
}

.student-detail-header strong {
    color: #f4c430;
    font-size: 12px;
}

.student-detail-header small {
    margin-top: 3px;
    color: #929aaa;
    font-size: 10px;
}

.student-detail-close {
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 8px;
    background: #d62828;
    color: white;
    font-size: 23px;
    cursor: pointer;
}

#studentDetailFrame {
    width: 100%;
    height: calc(100% - 58px);
    display: block;
    border: 0;
    background: #101116;
}

.student-detail-loading {
    position: absolute;
    inset: 58px 0 0;
    z-index: 2;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 10px;
    background: #101116;
    color: white;
}

.student-detail-loading span {
    color: #929aaa;
    font-size: 11px;
}

.student-detail-loading.hidden {
    display: none;
}

@media(max-width:600px) {
    .student-detail-modal {
        padding: 8px;
    }

    .student-detail-window {
        height: 94vh;
        border-radius: 10px;
    }
}
    </style>
</head>
<body>
<main class="container">
    <section class="heading">
        <div class="heading-brand">
            <img class="heading-logo" src="{{ asset('images/kepyar.png') }}" alt="Logo PSHT" onerror="this.style.display='none'">
            <div><h1>Manajemen Data Siswa</h1><p>Sistem Informasi Manajemen Anggota SH Terate · Cabang Sleman</p></div>
        </div>
    </section>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

    <section class="top-tools">
        <div class="stats">
            <article class="stat black"><small>TOTAL SELURUH SISWA</small><h2>{{ number_format($totalSiswa) }}</h2></article>
            <article class="stat green"><small>SISWA AKTIF</small><h2>{{ number_format($totalAktif) }}</h2></article>
            <article class="stat pink"><small>MENUNGGU PERSETUJUAN</small><h2>{{ number_format($totalPending) }}</h2></article>
        </div>
        <div class="top-actions">
            <a class="button secondary" href="{{ route(str_starts_with(request()->path(), 'dashboard/admin-ranting') ? 'dashboard.admin-ranting.siswa.index' : 'dashboard.admin-cabang.siswa.index') }}">Reset</a>
            <a class="button secondary" target="_blank" rel="noopener" href="{{ route(str_starts_with(request()->path(), 'dashboard/admin-ranting') ? 'dashboard.admin-ranting.siswa.print-all' : 'dashboard.admin-cabang.siswa.print-all', request()->query()) }}" title="Preview dan cetak seluruh daftar siswa">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v8H6z"/><path d="M18 12h.01"/></svg> Cetak All
            </a>
            <a href="{{ route(str_starts_with(request()->path(), 'dashboard/admin-ranting') ? 'dashboard.admin-ranting.siswa.create' : 'dashboard.admin-cabang.siswa.create') }}" class="button">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg> Tambah Siswa
            </a>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2 class="panel-title">Filter dan Pencarian Siswa</h2></div>
        <form id="studentFilterForm" action="{{ route(str_starts_with(request()->path(), 'dashboard/admin-ranting') ? 'dashboard.admin-ranting.siswa.index' : 'dashboard.admin-cabang.siswa.index') }}" method="GET">
            <div class="filters">
                <input type="search" name="search" placeholder="Cari nama, NIS, atau nomor telepon..." value="{{ request('search') }}">
                <select name="unit_id"><option value="">Semua Ranting / Komisariat</option>@foreach($units as $unit)<option value="{{ $unit->id }}" @selected(request('unit_id') == $unit->id)>{{ $unit->unit_name }}</option>@endforeach</select>
                <select name="rayon_id"><option value="">Semua Rayon</option>@foreach($rayons as $rayon)<option value="{{ $rayon->id }}" @selected(request('rayon_id') == $rayon->id)>{{ $rayon->rayon_name }}</option>@endforeach</select>
                <select name="level_id"><option value="">Semua Tingkat</option>@foreach($levels as $level)<option value="{{ $level->id }}" @selected(request('level_id') == $level->id)>{{ $level->level_name }}</option>@endforeach</select>
                <select name="status"><option value="">Semua Status</option><option value="active" @selected(request('status') === 'active')>Aktif</option><option value="pending" @selected(request('status') === 'pending')>Pending</option><option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option></select>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head"><h2 class="panel-title">Daftar Siswa</h2><span class="sub">{{ $students->total() }} data · Maksimal 10 siswa per halaman</span></div>
        <div class="table-wrap"><table>
            <thead><tr><th>No.</th><th>Foto</th><th>Nama Siswa</th><th>NIS</th><th>Ranting / Komisariat</th><th>Rayon</th><th>Tingkat</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($students as $index => $student)
                @php
                    $isAdminRanting = auth()->user()?->role?->name === 'admin_ranting';
                    $routePrefix = $isAdminRanting
                        ? 'dashboard.admin-ranting.siswa'
                        : 'dashboard.admin-cabang.siswa';
                    $nextStatus = $student->status === 'active' ? 'inactive' : 'active';
                    $photoUrl = $student->photo_path
                        ? route($routePrefix . '.photo', $student->id)
                        : null;
                @endphp
                <tr>
                    <td>{{ $students->firstItem() + $index }}</td>
                    <td>
                        @if($student->photo_path)
                            <img class="student-photo" src="{{ $photoUrl }}" alt="Foto {{ $student->full_name }}" data-preview="{{ $photoUrl }}" loading="lazy">
                        @else <div class="photo-empty" title="Belum ada foto"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4 3.5-6 8-6s7.2 2 8 6"/></svg></div>@endif
                    </td>
                    <td><span class="name">{{ $student->full_name }}</span><span class="sub">{{ $student->phone ?? 'Nomor telepon belum diisi' }}</span></td>
                    <td>{{ $student->nis ?? '-' }}</td><td>{{ $student->organizationalUnit?->unit_name ?? '-' }}</td><td>{{ $student->rayon?->rayon_name ?? '-' }}</td><td>{{ $student->currentLevel?->level_name ?? '-' }}</td><td>{{ $student->academicPeriod?->period_name ?? '-' }}</td>
                    <td>@if($student->status === 'active')<span class="badge badge-active">Aktif</span>@elseif($student->status === 'pending')<span class="badge badge-pending">Pending</span>@else<span class="badge badge-inactive">{{ ucfirst($student->status) }}</span>@endif</td>
                    <td>
                        <div class="actions">
                            <button type="button"
        class="icon-btn detail"
        title="Lihat detail siswa"
        aria-label="Detail siswa"
        data-student-detail="{{ route($routePrefix . '.show', $student->id) }}">
    <svg viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="9"/>
        <path d="M12 11v5m0-8h.01"/>
    </svg>
</button>
                            <a href="{{ route($routePrefix . '.edit', $student->id) }}"
                               class="icon-btn edit" title="Edit siswa" aria-label="Edit siswa">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/>
                                </svg>
                            </a>

                            <form action="{{ route($routePrefix . '.status', $student->id) }}"
                                  method="POST" style="display:inline"
                                  data-confirm="Yakin ingin {{ $nextStatus === 'active' ? 'mengaktifkan' : 'menonaktifkan' }} siswa {{ $student->full_name }}?" data-confirm-title="Konfirmasi Status" data-confirm-label="Ya, lanjutkan">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $nextStatus }}">
                                <button type="submit" class="icon-btn status"
                                        title="{{ $nextStatus === 'active' ? 'Aktifkan siswa' : 'Nonaktifkan siswa' }}"
                                        aria-label="{{ $nextStatus === 'active' ? 'Aktifkan siswa' : 'Nonaktifkan siswa' }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 2v10M5.6 5.6a9 9 0 1 0 12.8 0"/>
                                    </svg>
                                </button>
                            </form>

                            <form action="{{ route($routePrefix . '.destroy', $student->id) }}"
                                  method="POST" style="display:inline"
                                  data-confirm="Hapus permanen data siswa {{ $student->full_name }}? Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus Data Siswa" data-confirm-label="Ya, hapus" data-danger="true">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn delete"
                                        title="Hapus siswa" aria-label="Hapus siswa">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="empty">Belum ada data siswa yang ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="pagination"><span>Menampilkan {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }} dari {{ $students->total() }} siswa</span>{{ $students->onEachSide(1)->links() }}</div>
    </section>
</main>
<div class="loading-screen" id="pageLoading" aria-live="polite"><div class="loading-card"><div class="loading-spinner"></div><strong id="loadingTitle">Memproses data siswa...</strong><span id="loadingMessage">Mohon tunggu, jangan tutup halaman ini.</span></div></div>
<div class="photo-modal" id="photoPreviewModal" aria-hidden="true">
    <button class="photo-close" type="button" aria-label="Tutup preview">×</button>
    <img src="" alt="Preview foto siswa" id="photoPreviewImage">
</div>

<!-- POPUP DETAIL DATA SISWA -->
<div class="student-detail-modal" id="studentDetailModal" aria-hidden="true">
    <div class="student-detail-window" role="dialog" aria-modal="true" aria-label="Detail data siswa">
        <div class="student-detail-header">
            <div class="student-detail-brand">
                <img src="{{ asset('images/logopsht.png') }}" alt="Logo PSHT"
                     onerror="this.style.display='none'">
                <div>
                    <strong>DETAIL DATA DIRI SISWA</strong>
                    <small>SIMASHTER · PSHT CABANG SLEMAN</small>
                </div>
            </div>
            <button type="button" id="closeStudentDetail" class="student-detail-close" aria-label="Tutup">×</button>
        </div>
        <div class="student-detail-loading" id="studentDetailLoading">
            <div class="loading-spinner"></div>
            <strong>Memuat detail siswa...</strong>
            <span>Mohon tunggu sebentar.</span>
        </div>
        <iframe id="studentDetailFrame" title="Detail Data Siswa" src="about:blank"></iframe>
    </div>
</div>
<!-- AKHIR POPUP DETAIL -->

<div class="dialog-backdrop" id="actionDialog" aria-hidden="true"><div class="dialog" role="dialog" aria-modal="true" aria-labelledby="actionDialogTitle"><div class="dialog-icon" id="actionDialogIcon">!</div><h3 id="actionDialogTitle">Konfirmasi</h3><p id="actionDialogMessage">Apakah Anda yakin?</p><div class="dialog-actions"><button type="button" class="dialog-cancel" id="actionDialogCancel">Batal</button><button type="button" class="dialog-confirm" id="actionDialogConfirm">Ya, lanjutkan</button></div></div></div>
@if(session('success'))
<div class="dialog-backdrop open" id="successDialog" role="dialog" aria-modal="true"><div class="dialog"><div class="dialog-icon" style="background:#123823;color:#4ade80">✓</div><h3>Berhasil</h3><p>{{ session('success') }}</p><div class="dialog-actions"><button type="button" class="dialog-confirm" onclick="document.getElementById('successDialog').remove()">Tutup</button></div></div></div>
@endif

<footer class="footer">&copy; {{ date('Y') }} SIMASHTER · Sistem Informasi Manajemen Anggota SH Terate Cabang Sleman</footer>
<script>
(() => {
    const loading = document.getElementById('pageLoading');
    const showLoading = (title = 'Memproses data siswa...', message = 'Mohon tunggu, jangan tutup halaman ini.') => {
        document.getElementById('loadingTitle').textContent = title;
        document.getElementById('loadingMessage').textContent = message;
        loading?.classList.add('show');
    };
    const form = document.getElementById('studentFilterForm');
    if (form) {
        let timer;
        const search = form.querySelector('[name="search"]');
        search?.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => form.requestSubmit(), 500); });
        form.querySelectorAll('select').forEach(select => select.addEventListener('change', () => form.requestSubmit()));
        form.addEventListener('submit', () => showLoading('Memperbarui daftar siswa...', 'Sedang menerapkan pencarian dan filter.'));
    }
    document.querySelectorAll('a.button[href]').forEach(link => link.addEventListener('click', () => {
        if (link.target !== '_blank') showLoading('Membuka halaman...', 'Sedang menyiapkan halaman SIMASHTER.');
    }));
    const photoModal = document.getElementById('photoPreviewModal');
    const photoImage = document.getElementById('photoPreviewImage');
    document.querySelectorAll('[data-preview]').forEach(photo => photo.addEventListener('click', () => {
        photoImage.src = photo.dataset.preview; photoModal.classList.add('open'); photoModal.setAttribute('aria-hidden','false');
    }));
    const closePhoto = () => { photoModal?.classList.remove('open'); photoModal?.setAttribute('aria-hidden','true'); if(photoImage) photoImage.src=''; };
    photoModal?.querySelector('.photo-close')?.addEventListener('click',closePhoto);
    photoModal?.addEventListener('click',e=>{if(e.target===photoModal)closePhoto();});

    const dialog=document.getElementById('actionDialog');
    const title=document.getElementById('actionDialogTitle'), message=document.getElementById('actionDialogMessage');
    const confirmBtn=document.getElementById('actionDialogConfirm'), cancelBtn=document.getElementById('actionDialogCancel');
    let pendingForm=null;
    document.querySelectorAll('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{
        e.preventDefault(); pendingForm=f; title.textContent=f.dataset.confirmTitle||'Konfirmasi';
        message.textContent=f.dataset.confirm||'Apakah Anda yakin?'; confirmBtn.textContent=f.dataset.confirmLabel||'Ya, lanjutkan';
        confirmBtn.classList.toggle('danger',f.dataset.danger==='true'); dialog.classList.add('open'); dialog.setAttribute('aria-hidden','false');
    }));
    const closeDialog=()=>{dialog.classList.remove('open');dialog.setAttribute('aria-hidden','true');pendingForm=null;};
    cancelBtn?.addEventListener('click',closeDialog);
    confirmBtn?.addEventListener('click',()=>{if(pendingForm){const f=pendingForm;pendingForm=null;dialog.classList.remove('open');showLoading('Menyimpan perubahan...', 'Sedang memproses permintaan.');f.submit();}});
    dialog?.addEventListener('click',e=>{if(e.target===dialog)closeDialog();});
    document.addEventListener('keydown',e=>{if(e.key==='Escape'){closePhoto();if(dialog?.classList.contains('open'))closeDialog();}});


    // =====================================
    // POPUP DETAIL DATA DIRI SISWA
    // =====================================
    const detailModal = document.getElementById('studentDetailModal');
    const detailFrame = document.getElementById('studentDetailFrame');
    const detailLoading = document.getElementById('studentDetailLoading');
    const closeDetailButton = document.getElementById('closeStudentDetail');
    let detailLoadTimeout = null;

    function openStudentDetail(url) {
        if (!detailModal || !detailFrame || !url) return;

        if (detailLoading) {
            detailLoading.classList.remove('hidden');
            const loadingTitle = detailLoading.querySelector('strong');
            const loadingText = detailLoading.querySelector('span');
            if (loadingTitle) loadingTitle.textContent = 'Memuat detail siswa...';
            if (loadingText) loadingText.textContent = 'Mohon tunggu sebentar.';
        }

        detailModal.classList.add('open');
        detailModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        clearTimeout(detailLoadTimeout);
        detailFrame.src = url;

        detailLoadTimeout = setTimeout(() => {
            if (detailLoading && !detailLoading.classList.contains('hidden')) {
                const loadingTitle = detailLoading.querySelector('strong');
                const loadingText = detailLoading.querySelector('span');
                if (loadingTitle) loadingTitle.textContent = 'Halaman membutuhkan waktu lebih lama';
                if (loadingText) loadingText.textContent = 'Periksa koneksi atau buka detail melalui tab baru.';
            }
        }, 15000);
    }

    function closeStudentDetail() {
        if (!detailModal) return;

        detailModal.classList.remove('open');
        detailModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        clearTimeout(detailLoadTimeout);

        setTimeout(() => {
            if (!detailModal.classList.contains('open') && detailFrame) {
                detailFrame.src = 'about:blank';
                detailLoading?.classList.remove('hidden');
            }
        }, 200);
    }

    // Delegated click handler: works for every row and after dynamic DOM updates.
    document.addEventListener('click', event => {
        const button = event.target.closest('[data-student-detail]');
        if (!button) return;
        event.preventDefault();
        openStudentDetail(button.dataset.studentDetail);
    });

    detailFrame?.addEventListener('load', () => {
        if (detailFrame.getAttribute('src') !== 'about:blank') {
            clearTimeout(detailLoadTimeout);
            detailLoading?.classList.add('hidden');
        }
    });

    closeDetailButton?.addEventListener('click', closeStudentDetail);

    // Klik area gelap di luar jendela detail tidak menutup popup.
    // Popup hanya dapat ditutup melalui tombol X.
    detailModal?.addEventListener('click', event => {
        if (event.target === detailModal) {
            event.preventDefault();
            event.stopPropagation();
        }
    });

})();
</script>
</body>
</html>
