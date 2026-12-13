
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Wilayah | SIMASHTER</title>

    <style>
        :root {
            --bg:#0c0d12;
            --panel:#151720;
            --panel2:#1d202b;
            --line:rgba(255,255,255,.09);
            --text:#f5f5f7;
            --muted:#989eaf;
            --yellow:#f5c400;
            --red:#e34242;
            --green:#22c55e;
            --radius:16px;
        }

        * {box-sizing:border-box}

        body {
            margin:0;
            background:
                radial-gradient(circle at 90% 0%,rgba(245,196,0,.07),transparent 30%),
                var(--bg);
            color:var(--text);
            font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;
            font-size:14px;
        }

        button,input,select,textarea {font:inherit}
        button,a {cursor:pointer}

        .wrap {
            max-width:1400px;
            margin:auto;
            padding:30px 26px 55px;
        }

        .top {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:28px;
        }

        .eyebrow {
            color:var(--yellow);
            font-size:11px;
            font-weight:850;
            letter-spacing:2px;
            text-transform:uppercase;
        }

        .title {
            font-size:clamp(25px,4vw,34px);
            font-weight:850;
            letter-spacing:-1.3px;
            margin:9px 0;
        }

        .sub {
            color:var(--muted);
            line-height:1.7;
            margin:0;
        }

        .actions,.filters,.form-actions,.row-actions {
            display:flex;
            align-items:center;
            gap:9px;
            flex-wrap:wrap;
        }

        .btn {
            display:inline-flex;
            justify-content:center;
            align-items:center;
            gap:8px;
            border:1px solid var(--line);
            border-radius:10px;
            padding:10px 15px;
            color:var(--text);
            background:var(--panel2);
            text-decoration:none;
            font-size:13px;
            font-weight:750;
            transition:.2s;
        }

        .btn:hover {transform:translateY(-2px);border-color:var(--yellow)}
        .btn-primary {background:var(--yellow);color:#17130a;border-color:var(--yellow)}
        .btn-danger {background:rgba(227,66,66,.12);color:#ffaaaa;border-color:rgba(227,66,66,.3)}
        .btn-success {background:rgba(34,197,94,.12);color:#86efac;border-color:rgba(34,197,94,.3)}
        .btn-small {padding:7px 10px;font-size:12px}

        .stats {
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:13px;
            margin:24px 0;
        }

        .stat,.panel {
            background:linear-gradient(145deg,rgba(255,255,255,.025),transparent),var(--panel);
            border:1px solid var(--line);
            border-radius:var(--radius);
        }

        .stat {
            position:relative;
            overflow:hidden;
            padding:19px;
            transition:transform .25s ease, box-shadow .25s ease;
        }
        .stat-label {color:var(--muted);font-size:12px}
        .stat-value {font-size:27px;font-weight:850;margin-top:8px}
        .stat-foot {font-size:11px;color:var(--muted);margin-top:5px}

        /* EMPAT WARNA KARTU STATISTIK MANAJEMEN WILAYAH */
        .stat-accent-black {
            background:linear-gradient(145deg,#292929,#101010);
            border:1px solid rgba(255,255,255,.18);
            border-top:4px solid #777777;
            color:#ffffff;
        }
        .stat-accent-black .stat-label,
        .stat-accent-black .stat-foot {color:#c7c7c7}

        .stat-accent-pink {
            background:linear-gradient(145deg,#482238,#21131d);
            border:1px solid rgba(244,114,182,.35);
            border-top:4px solid #ec4899;
            color:#ffffff;
        }
        .stat-accent-pink .stat-label,
        .stat-accent-pink .stat-foot {color:#f5c2dc}

        .stat-accent-green {
            background:linear-gradient(145deg,#174333,#10231c);
            border:1px solid rgba(52,211,153,.35);
            border-top:4px solid #22c55e;
            color:#ffffff;
        }
        .stat-accent-green .stat-label,
        .stat-accent-green .stat-foot {color:#b9e8ce}

        .stat-accent-white {
            background:linear-gradient(145deg,#ffffff,#e8edf3);
            border:1px solid #ffffff;
            border-top:4px solid #ffffff;
            color:#111827;
        }
        .stat-accent-white .stat-label,
        .stat-accent-white .stat-foot {color:#475569}
        .stat-accent-white .stat-value {color:#111827}

        .stat-accent-black:hover,
        .stat-accent-pink:hover,
        .stat-accent-green:hover,
        .stat-accent-white:hover {
            transform:translateY(-3px);
            box-shadow:0 12px 26px rgba(0,0,0,.2);
        }

        .panel {padding:21px;margin-bottom:19px}

        .panel-head {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            margin-bottom:17px;
        }

        .panel-title {font-size:15px;font-weight:850}
        .panel-subtitle {font-size:12px;color:var(--muted);margin-top:5px}

        .filters {margin-top:18px}
        .field {
            width:100%;
            background:#0e1017;
            color:var(--text);
            border:1px solid var(--line);
            border-radius:10px;
            padding:12px 13px;
            outline:none;
            transition:.2s;
        }

        .field:focus {border-color:var(--yellow);box-shadow:0 0 0 3px rgba(245,196,0,.08)}
        .search {flex:1;min-width:220px}
        .select {width:auto;min-width:160px}

        .table-wrap {overflow-x:auto;margin-top:20px}
        table {width:100%;border-collapse:collapse;min-width:850px}

        th {
            text-align:left;
            color:var(--muted);
            font-size:10px;
            text-transform:uppercase;
            letter-spacing:1px;
            font-weight:850;
            padding:14px 12px;
            border-bottom:1px solid var(--line);
        }

        td {
            padding:15px 12px;
            border-bottom:1px solid var(--line);
            vertical-align:middle;
        }

        tbody tr {transition:background .2s}
        tbody tr:hover {background:rgba(255,255,255,.025)}
        tbody tr:last-child td {border-bottom:0}

        .unit-name {font-weight:800;font-size:13px}
        .unit-code {font-size:11px;color:var(--muted);margin-top:5px}

        .type-badge,.pill {
            display:inline-flex;
            align-items:center;
            padding:6px 10px;
            border-radius:99px;
            font-size:10px;
            font-weight:850;
            letter-spacing:.3px;
        }

        .type-ranting {background:rgba(245,196,0,.12);color:#f5d65c}
        .type-komisariat {background:rgba(96,165,250,.12);color:#93c5fd}
        .pill-active {background:rgba(34,197,94,.12);color:#86efac}
        .pill-inactive {background:rgba(227,66,66,.12);color:#fca5a5}

        .rayon-count {color:var(--muted);font-size:12px}
        .empty {text-align:center;color:var(--muted);padding:45px 15px}
        .empty-icon {font-size:32px;margin-bottom:10px}

        .pagination {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            margin-top:18px;
            color:var(--muted);
            font-size:12px;
        }

        .pagination a,.pagination button {
            color:var(--yellow);
            text-decoration:none;
        }

        .pagination nav {display:flex;gap:5px}

        .pagination-wrap {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            width:100%;
            margin-top:18px;
            padding:12px 0 2px;
        }
        .pagination-info {
            color:var(--muted);
            font-size:12px;
            white-space:nowrap;
        }
        .custom-pagination {
            display:flex;
            align-items:center;
            justify-content:flex-end;
            flex-wrap:wrap;
            gap:6px;
            margin-left:auto;
        }
        .custom-pagination .page-btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:34px;
            height:34px;
            border:1px solid #30333d;
            border-radius:9px;
            background:#171922;
            color:#d1d5db;
            font-size:13px;
            line-height:1;
            text-decoration:none;
        }
        .custom-pagination .page-btn:hover {
            border-color:var(--yellow);
            color:var(--yellow);
        }
        .custom-pagination .page-btn.active {
            background:var(--yellow);
            border-color:var(--yellow);
            color:#111111;
            font-weight:800;
        }
        .custom-pagination .page-btn.disabled {
            opacity:.35;
            cursor:not-allowed;
        }
        .pagination nav span[aria-current="page"] span {
            background:var(--yellow);
            color:#17130a;
            border-radius:7px;
        }

        .form-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:17px;
        }

        .form-group label {
            display:block;
            font-size:12px;
            color:var(--muted);
            margin-bottom:8px;
            font-weight:700;
        }

        .form-group.full {grid-column:1/-1}
        textarea.field {resize:vertical}
        .required {color:var(--yellow)}
        .helper {color:var(--muted);font-size:11px;line-height:1.6;margin-top:7px}
        .error {color:#fca5a5;font-size:11px;margin-top:6px}

        .form-actions {margin-top:20px}

        .notice-errors {
            padding:14px 16px;
            border:1px solid rgba(227,66,66,.3);
            background:rgba(227,66,66,.09);
            color:#fecaca;
            border-radius:12px;
            margin-bottom:18px;
        }

        .toast {
            position:fixed;
            right:25px;
            top:25px;
            z-index:1000;
            width:min(390px,calc(100% - 32px));
            display:flex;
            gap:13px;
            align-items:flex-start;
            padding:17px;
            border:1px solid rgba(34,197,94,.3);
            background:#171e1b;
            border-radius:15px;
            box-shadow:0 18px 55px rgba(0,0,0,.4);
            animation:toastIn .35s ease;
        }

        .toast-icon {
            width:36px;height:36px;
            flex-shrink:0;
            display:grid;
            place-items:center;
            border-radius:50%;
            background:rgba(34,197,94,.15);
            color:#86efac;
            font-size:19px;
        }

        .toast strong {display:block;font-size:13px}
        .toast p {font-size:12px;color:#b8c3bc;line-height:1.6;margin:5px 0 0}
        .toast-close {margin-left:auto;background:none;border:0;color:#aaa;font-size:20px}
        .toast.hide {animation:toastOut .3s forwards}

        @keyframes toastIn {
            from {opacity:0;transform:translateY(-15px)}
            to {opacity:1;transform:translateY(0)}
        }

        @keyframes toastOut {
            to {opacity:0;transform:translateY(-12px)}
        }

        .modal-overlay {
            position:fixed;
            inset:0;
            z-index:1100;
            display:none;
            align-items:center;
            justify-content:center;
            padding:20px;
            background:rgba(0,0,0,.72);
            backdrop-filter:blur(7px);
        }

        .modal-overlay.show {display:flex}

        .modal {
            width:min(420px,100%);
            padding:25px;
            border:1px solid var(--line);
            border-radius:19px;
            background:#191b24;
            box-shadow:0 25px 80px rgba(0,0,0,.5);
            animation:modalIn .25s ease;
        }

        @keyframes modalIn {
            from {opacity:0;transform:scale(.96)}
            to {opacity:1;transform:scale(1)}
        }

        .modal-icon {
            width:48px;height:48px;
            display:grid;place-items:center;
            border-radius:14px;
            background:rgba(245,196,0,.12);
            color:var(--yellow);
            font-size:23px;
            margin-bottom:16px;
        }

        .modal h3 {margin:0 0 8px;font-size:18px}
        .modal p {color:var(--muted);font-size:13px;line-height:1.7}
        .modal-actions {display:flex;justify-content:flex-end;gap:9px;margin-top:22px}

        .helper-note {
            color:var(--muted);
            font-size:11px;
            line-height:1.7;
            margin-top:15px;
        }

        @media(max-width:850px) {
            .stats {grid-template-columns:repeat(2,minmax(0,1fr))}
            .top {align-items:flex-start;flex-direction:column}
        }

        @media(max-width:600px) {
            .wrap {padding:20px 14px 35px}
            .stats {gap:8px}
            .stat {padding:14px}
            .stat-value {font-size:23px}
            .form-grid {grid-template-columns:1fr}
            .form-group.full {grid-column:auto}
            .filters>* {width:100%}
            .select {width:100%}
            .pagination {align-items:flex-start;flex-direction:column}
            .pagination-wrap {align-items:flex-start;flex-direction:column}
            .custom-pagination {margin-left:0}
            .panel {padding:15px}
        }

        
/* PAGINATION MANUAL SIMASHTER */
.pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    width: 100%;
    min-height: 44px;
    margin-top: 18px;
    padding: 12px 0 2px;
}

.pagination-info {
    color: #9ca3af;
    font-size: 12px;
    white-space: nowrap;
}

.custom-pagination {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 6px;
    margin-left: auto;
}

.custom-pagination .page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    padding: 0;
    border: 1px solid #30333d;
    border-radius: 9px;
    background: #171922;
    color: #d1d5db;
    font-size: 13px;
    line-height: 1;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.custom-pagination .page-btn:hover {
    border-color: #facc15;
    color: #facc15;
}

.custom-pagination .page-btn.active {
    background: #facc15;
    border-color: #facc15;
    color: #111;
    font-weight: 700;
}

.custom-pagination .page-btn.disabled {
    opacity: .35;
    cursor: not-allowed;
}

@media (max-width: 600px) {
    .pagination-wrap {
        align-items: flex-start;
        flex-direction: column;
    }

    .custom-pagination {
        margin-left: 0;
    }
}

    </style>
</head>

<body>

<div class="wrap">

    <header class="top">
        <div>
            <div class="eyebrow">SIMASHTER · MASTER DATA</div>
            <h1 class="title">Manajemen Wilayah</h1>
            <p class="sub">
                Pengelolaan Ranting dan Komisariat PSHT Cabang Sleman
                dalam satu sistem terintegrasi.
            </p>
        </div>

        <div class="actions">
            <a href="{{ route('dashboard.admin-cabang.index') }}" class="btn">
                ← Dashboard
            </a>

            <a href="{{ route('dashboard.admin-cabang.organizational-units.create', ['type'=>'ranting']) }}"
               class="btn btn-primary">
                ＋ Tambah Wilayah
            </a>
        </div>
    </header>

    @if($errors->any())
        <div class="notice-errors">
            <strong><span>!</span> Data belum dapat disimpan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTIK -->
    <section class="stats">

        <article class="stat stat-accent-black">
            <div class="stat-label">Total Wilayah Organisasi</div>
            <div class="stat-value">{{ number_format($totalUnits,0,',','.') }}</div>
            <div class="stat-foot">Ranting + Komisariat</div>
        </article>

        <article class="stat stat-accent-pink">
            <div class="stat-label">Total Ranting</div>
            <div class="stat-value">{{ number_format($rantingUnits,0,',','.') }}</div>
            <div class="stat-foot">Unit tingkat Ranting</div>
        </article>

        <article class="stat stat-accent-green">
            <div class="stat-label">Total Komisariat</div>
            <div class="stat-value">{{ number_format($komisariatUnits,0,',','.') }}</div>
            <div class="stat-foot">Unit tingkat Komisariat</div>
        </article>

        <article class="stat stat-accent-white">
            <div class="stat-label">Wilayah Aktif</div>
            <div class="stat-value">{{ number_format($activeUnits,0,',','.') }}</div>
            <div class="stat-foot">Nonaktif: {{ number_format($inactiveUnits,0,',','.') }}</div>
        </article>

    </section>

    <!-- FORM TAMBAH / EDIT -->
    @if($formMode)

        <section class="panel" id="unit-form">

            <div class="panel-head">
                <div>
                    <div class="panel-title">
                        {{ $formMode === 'edit' ? 'Edit Wilayah Organisasi' : 'Tambah Wilayah Organisasi' }}
                    </div>
                    <div class="panel-subtitle">
                        Lengkapi informasi organisasi dengan benar.
                    </div>
                </div>

                <a href="{{ route('dashboard.admin-cabang.organizational-units.index',['type'=>'ranting']) }}"
                   class="btn btn-small">Tutup ×</a>
            </div>

            <form method="POST"
                  action="{{ $formMode === 'edit'
                    ? route('dashboard.admin-cabang.organizational-units.update',[
                        'type'=>'ranting',
                        'organizationalUnit'=>$editingUnit->id
                    ])
                    : route('dashboard.admin-cabang.organizational-units.store',['type'=>'ranting']) }}">

                @csrf

                @if($formMode === 'edit')
                    @method('PUT')
                @endif

                <div class="form-grid">

                    <div class="form-group">
                        <label for="unit_type">Jenis Organisasi <span class="required">*</span></label>

                        <select class="field" id="unit_type" name="unit_type" required>
                            <option value="">Pilih jenis organisasi</option>

                            <option value="RANTING"
                                @selected(old('unit_type',$editingUnit?->unit_type) === 'RANTING')>
                                Ranting
                            </option>

                            <option value="KOMISARIAT"
                                @selected(old('unit_type',$editingUnit?->unit_type) === 'KOMISARIAT')>
                                Komisariat
                            </option>
                        </select>

                        @error('unit_type')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="unit_code">Kode Organisasi <span class="required">*</span></label>

                        <input class="field"
                               id="unit_code"
                               name="unit_code"
                               maxlength="30"
                               required
                               value="{{ old('unit_code',$editingUnit?->unit_code) }}"
                               placeholder="Contoh: RNT-SLM">

                        <div class="helper">Maksimal 30 karakter dan harus unik.</div>

                        @error('unit_code')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="unit_name">Nama Organisasi <span class="required">*</span></label>

                        <input class="field"
                               id="unit_name"
                               name="unit_name"
                               maxlength="150"
                               required
                               value="{{ old('unit_name',$editingUnit?->unit_name) }}"
                               placeholder="Masukkan nama organisasi">

                        @error('unit_name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="chairperson">Ketua / Penanggung Jawab</label>

                        <input class="field"
                               id="chairperson"
                               name="chairperson"
                               maxlength="150"
                               value="{{ old('chairperson',$editingUnit?->chairperson) }}"
                               placeholder="Nama ketua">
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor Telepon</label>

                        <input class="field"
                               id="phone"
                               name="phone"
                               maxlength="30"
                               value="{{ old('phone',$editingUnit?->phone) }}"
                               placeholder="Nomor telepon">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>

                        <input class="field"
                               id="email"
                               name="email"
                               type="email"
                               maxlength="255"
                               value="{{ old('email',$editingUnit?->email) }}"
                               placeholder="email@contoh.com">

                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label for="address">Alamat Organisasi</label>

                        <textarea class="field"
                                  id="address"
                                  name="address"
                                  rows="3"
                                  maxlength="5000"
                                  placeholder="Masukkan alamat lengkap organisasi">{{ old('address',$editingUnit?->address) }}</textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        {{ $formMode === 'edit' ? '✓ Simpan Perubahan' : '＋ Simpan Wilayah' }}
                    </button>

                    <a href="{{ route('dashboard.admin-cabang.organizational-units.index',['type'=>'ranting']) }}"
                       class="btn">Batal</a>
                </div>

                <p class="helper-note">
                    Catatan: Ranting dapat memiliki Rayon. Komisariat merupakan unit
                    organisasi setingkat Ranting dan tidak memiliki Rayon.
                    Perubahan jenis Ranting yang masih memiliki Rayon akan ditolak
                    demi menjaga integritas data.
                </p>

            </form>
        </section>

    @endif

    <!-- DAFTAR WILAYAH -->
    <section class="panel">

        <div class="panel-head">
            <div>
                <div class="panel-title">Daftar Wilayah Organisasi</div>
                <div class="panel-subtitle">
                    Seluruh data Ranting dan Komisariat ditampilkan bersama.
                </div>
            </div>

            <span class="type-badge type-ranting">DATA TERPADU</span>
        </div>

        <!-- FILTER OTOMATIS -->
        <form id="filterForm"
              class="filters"
              method="GET"
              action="{{ route('dashboard.admin-cabang.organizational-units.index',['type'=>'ranting']) }}">

            <input type="search"
                   class="field search"
                   id="searchInput"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="⌕  Cari nama, kode, atau ketua organisasi...">

            <select class="field select" id="typeFilter" name="unit_type">
                <option value="">Semua Jenis</option>
                <option value="RANTING" @selected(request('unit_type') === 'RANTING')>Ranting</option>
                <option value="KOMISARIAT" @selected(request('unit_type') === 'KOMISARIAT')>Komisariat</option>
            </select>

            <select class="field select" id="statusFilter" name="status">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>

            <a class="btn" href="{{ route('dashboard.admin-cabang.organizational-units.index',['type'=>'ranting']) }}">
                ↺ Reset
            </a>

        </form>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Unit Organisasi</th>
                        <th>Jenis</th>
                        <th>Ketua / Penanggung Jawab</th>
                        <th>Rayon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($units as $index => $unit)

                    <tr>

                        <td>{{ $units->firstItem() + $index }}</td>

                        <td>
                            <div class="unit-name">{{ $unit->unit_name }}</div>
                            <div class="unit-code">{{ $unit->unit_code }}</div>
                        </td>

                        <td>
                            @if($unit->unit_type === 'RANTING')
                                <span class="type-badge type-ranting">RANTING</span>
                            @else
                                <span class="type-badge type-komisariat">KOMISARIAT</span>
                            @endif
                        </td>

                        <td>{{ $unit->chairperson ?: '—' }}</td>

                        <td>
                            @if($unit->unit_type === 'RANTING')
                                <span class="rayon-count">{{ $unit->rayons_count }} Rayon</span>
                            @else
                                <span class="rayon-count">Tidak memiliki Rayon</span>
                            @endif
                        </td>

                        <td>
                            <span class="pill {{ $unit->status === 'active' ? 'pill-active' : 'pill-inactive' }}">
                                {{ $unit->status === 'active' ? '● AKTIF' : '● NONAKTIF' }}
                            </span>
                        </td>

                        <td>
                            <div class="row-actions">

                                <a class="btn btn-small"
                                   href="{{ route('dashboard.admin-cabang.organizational-units.edit',[
                                        'type'=>'ranting',
                                        'organizationalUnit'=>$unit->id
                                   ]) }}">
                                    ✎ Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('dashboard.admin-cabang.organizational-units.status',[
                                        'type'=>'ranting',
                                        'organizationalUnit'=>$unit->id
                                      ]) }}"
                                      class="status-form"
                                      data-name="{{ $unit->unit_name }}"
                                      data-action="{{ $unit->status === 'active' ? 'nonaktifkan' : 'aktifkan' }}">

                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden"
                                           name="status"
                                           value="{{ $unit->status === 'active' ? 'inactive' : 'active' }}">

                                    <button type="submit"
                                            class="btn btn-small {{ $unit->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                                        {{ $unit->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            <div class="empty-icon">⌕</div>
                            <strong>Data tidak ditemukan</strong>
                            <p>Coba ubah kata kunci atau filter pencarian Anda.</p>
                        </td>
                    </tr>

                @endforelse

                </tbody>
            </table>

        </div>

        <div class="pagination-wrap">
            <div class="pagination-info">
                Menampilkan {{ $units->firstItem() ?? 0 }}
                – {{ $units->lastItem() ?? 0 }}
                dari {{ $units->total() }} wilayah
            </div>

            @if ($units->hasPages())
                <nav class="custom-pagination" aria-label="Navigasi halaman">
                    @if ($units->onFirstPage())
                        <span class="page-btn disabled">‹</span>
                    @else
                        <a class="page-btn" href="{{ $units->previousPageUrl() }}">‹</a>
                    @endif

                    @for ($page = 1; $page <= $units->lastPage(); $page++)
                        @if ($page == $units->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a class="page-btn" href="{{ $units->url($page) }}">{{ $page }}</a>
                        @endif
                    @endfor

                    @if ($units->hasMorePages())
                        <a class="page-btn" href="{{ $units->nextPageUrl() }}">›</a>
                    @else
                        <span class="page-btn disabled">›</span>
                    @endif
                </nav>
            @endif
        </div>

    </section>

    <p class="helper-note">
        SIMASHTER · Sistem Informasi Manajemen SH Terate · PSHT Cabang Sleman
        <br>
        Data nonaktif tidak dihapus secara permanen. Riwayat organisasi dan
        hubungan data tetap dipertahankan.
    </p>

</div>

<!-- TOAST NOTIFICATION -->
@if(session('toast'))
    <div class="toast" id="toastNotification">
        <div class="toast-icon">✓</div>

        <div>
            <strong>{{ session('toast.title') }}</strong>
            <p>{{ session('toast.message') }}</p>
        </div>

        <button class="toast-close"
                type="button"
                onclick="closeToast()">×</button>
    </div>
@endif

<!-- MODAL KONFIRMASI -->
<div class="modal-overlay" id="confirmModal">

    <div class="modal">

        <div class="modal-icon">⚠</div>

        <h3 id="modalTitle">Konfirmasi tindakan</h3>

        <p id="modalMessage">
            Apakah Anda yakin ingin melanjutkan tindakan ini?
        </p>

        <div class="modal-actions">

            <button type="button" class="btn" id="cancelAction">
                Batal
            </button>

            <button type="button" class="btn btn-danger" id="confirmAction">
                Ya, lanjutkan
            </button>

        </div>

    </div>

</div>

<script>
    // PENCARIAN OTOMATIS
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const typeFilter = document.getElementById('typeFilter');
    const statusFilter = document.getElementById('statusFilter');

    let searchTimer;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            filterForm.requestSubmit();
        }, 400);
    });

    typeFilter.addEventListener('change', () => {
        filterForm.requestSubmit();
    });

    statusFilter.addEventListener('change', () => {
        filterForm.requestSubmit();
    });

    // TOAST
    function closeToast() {
        const toast = document.getElementById('toastNotification');

        if (toast) {
            toast.classList.add('hide');

            setTimeout(() => toast.remove(), 300);
        }
    }

    const toast = document.getElementById('toastNotification');

    if (toast) {
        setTimeout(closeToast, 5000);
    }

    // MODAL KONFIRMASI STATUS
    const modal = document.getElementById('confirmModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalMessage = document.getElementById('modalMessage');
    const confirmButton = document.getElementById('confirmAction');
    const cancelButton = document.getElementById('cancelAction');

    let selectedForm = null;

    document.querySelectorAll('.status-form').forEach(form => {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            selectedForm = this;

            const name = this.dataset.name;
            const action = this.dataset.action;

            modalTitle.textContent = 'Konfirmasi perubahan status';

            modalMessage.textContent =
                `Apakah Anda yakin ingin ${action} ${name}? Data dan riwayat organisasi tetap tersimpan.`;

            confirmButton.textContent = 'Ya, ' + action;

            modal.classList.add('show');
        });

    });

    confirmButton.addEventListener('click', function () {
        if (selectedForm) {
            confirmButton.disabled = true;
            confirmButton.textContent = 'Memproses...';
            selectedForm.submit();
        }
    });

    function closeModal() {
        modal.classList.remove('show');
        selectedForm = null;
        confirmButton.disabled = false;
        confirmButton.textContent = 'Ya, lanjutkan';
    }

    cancelButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });
</script>

</body>
</html>
