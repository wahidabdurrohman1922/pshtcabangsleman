<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Pendaftaran | SIMASHTER</title>

    <style>
        :root {
            --bg: #0b0d12;
            --panel: #141720;
            --panel-2: #191e29;
            --line: #2b303c;
            --text: #f4f6fa;
            --muted: #929aaa;
            --gold: #f4c430;
            --green: #22c55e;
            --red: #ef5265;
            --yellow: #facc15;
            --blue: #60a5fa;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            background: var(--bg);
        }

        body {
            margin: 0;
            color: var(--text);
            background: var(--bg);
            font: 13px/1.5 Inter, Arial, sans-serif;
        }

        button, input, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .container {
            width: min(100%, 1450px);
            margin: auto;
            padding: 17px 19px 25px;
        }

        /* HEADER */

        .heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .heading-logo {
            width: 49px;
            height: 49px;
            object-fit: contain;
            padding: 3px;
            border-radius: 10px;
            background: rgba(255,255,255,.05);
        }

        .heading h1 {
            margin: 0 0 4px;
            font-size: 21px;
            font-weight: 900;
        }

        .heading p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        .heading-tag {
            margin-left: auto;
            padding: 7px 11px;
            border: 1px solid rgba(244,196,48,.25);
            border-radius: 8px;
            color: var(--gold);
            background: rgba(244,196,48,.08);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* ALERT */

        .alert {
            padding: 11px 14px;
            margin-bottom: 13px;
            border-radius: 9px;
            font-size: 12px;
        }

        .alert-success {
            color: #86efac;
            background: #102d20;
            border: 1px solid #236a42;
        }

        .alert-error {
            color: #fda4af;
            background: #35191e;
            border: 1px solid #8f3442;
        }

        /* STATISTICS */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 11px;
            margin-bottom: 14px;
        }

        .stat {
            position: relative;
            min-height: 91px;
            overflow: hidden;
            padding: 14px 16px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 11px;
            background: var(--panel);
        }

        .stat::before {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 4px;
            background: var(--accent);
            content: "";
        }

        .stat small {
            display: block;
            color: #b6bdca;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .stat strong {
            display: block;
            margin-top: 7px;
            color: var(--accent);
            font-size: 27px;
            line-height: 1;
        }

        .stat.pending {
            --accent: #facc15;
        }

        .stat.approved {
            --accent: #4ade80;
        }

        .stat.rejected {
            --accent: #fb7185;
        }

        /* PANEL */

        .panel {
            margin-bottom: 14px;
            padding: 15px;
            border: 1px solid var(--line);
            border-radius: 11px;
            background: var(--panel);
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 13px;
        }

        .panel-title {
            margin: 0;
            font-size: 14px;
            font-weight: 900;
        }

        .panel-description {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 10px;
        }

        .pending-label {
            padding: 5px 9px;
            border-radius: 20px;
            color: #facc15;
            background: #3b2c0d;
            font-size: 10px;
            font-weight: 900;
        }

        /* SEARCH */

        .search-row {
            display: flex;
            gap: 9px;
        }

        .search-input {
            width: 100%;
            height: 39px;
            padding: 8px 12px;
            border: 1px solid #343a47;
            border-radius: 8px;
            outline: none;
            color: white;
            background: #0c0f15;
        }

        .search-input:focus {
            border-color: var(--gold);
        }

        .search-count {
            display: flex;
            align-items: center;
            padding: 0 12px;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--muted);
            white-space: nowrap;
            font-size: 11px;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 9px;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th, td {
            padding: 11px 10px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid #292e39;
            font-size: 10px;
        }

        th {
            color: var(--gold);
            background: #202532;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: .45px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody tr {
            transition: background .2s ease;
        }

        tbody tr:hover {
            background: #1b202b;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .student-name {
            color: #fff;
            font-weight: 900;
            font-size: 11px;
        }

        .student-sub {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 900;
            white-space: nowrap;
        }

        .badge-pending {
            color: #facc15;
            background: #3b2c0d;
        }

        .badge-approved {
            color: #86efac;
            background: #123823;
        }

        .badge-rejected {
            color: #fda4af;
            background: #3a2025;
        }

        .level-badge {
            color: #e9d5ff;
            background: #302044;
        }

        /* BUTTONS */

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 31px;
            padding: 7px 10px;
            border: 0;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 900;
            text-decoration: none;
            white-space: nowrap;
            transition: filter .2s ease, transform .2s ease;
        }

        .btn:hover {
            filter: brightness(1.12);
            transform: translateY(-1px);
        }

        .btn-detail {
            color: #dbeafe;
            background: #20334e;
            border: 1px solid #34567f;
        }

        .btn-approve {
            color: #092515;
            background: #4ade80;
        }

        .btn-reject {
            color: white;
            background: #d94358;
        }

        .btn-secondary {
            color: #e5e7eb;
            background: #303644;
        }

        /* DETAIL */

        .detail-row {
            display: none;
        }

        .detail-row.open {
            display: table-row;
        }

        .detail-box {
            padding: 14px;
            border: 1px solid #343b49;
            border-radius: 9px;
            background: #10141d;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .detail-item small {
            display: block;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 9px;
        }

        .detail-item strong {
            display: block;
            color: #f3f4f6;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        /* EMPTY STATE */

        .empty {
            padding: 42px 15px !important;
            color: var(--muted);
            text-align: center !important;
        }

        .empty-icon {
            display: block;
            margin-bottom: 10px;
            color: #4ade80;
            font-size: 30px;
        }

        .empty strong {
            display: block;
            margin-bottom: 5px;
            color: #e5e7eb;
            font-size: 13px;
        }

        /* PAGINATION */

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
            color: var(--muted);
            font-size: 10px;
        }

        .pagination nav {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pagination nav a,
        .pagination nav span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 29px;
            padding: 0 9px;
            border: 1px solid #353c49;
            border-radius: 6px;
            color: #e5e7eb;
            background: #202532;
            text-decoration: none;
        }

        .pagination nav span[aria-current="page"] span {
            color: #171717;
            background: var(--gold);
            border-color: var(--gold);
            font-weight: 900;
        }

        /* DECISION DIALOG */

        .dialog-backdrop {
            position: fixed;
            inset: 0;
            z-index: 100000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(0,0,0,.76);
            backdrop-filter: blur(6px);
        }

        .dialog-backdrop.open {
            display: flex;
        }

        .dialog {
            width: min(100%, 440px);
            padding: 22px;
            border: 1px solid #414958;
            border-radius: 15px;
            background: #191e29;
            box-shadow: 0 25px 80px rgba(0,0,0,.6);
        }

        .dialog h3 {
            margin: 0 0 7px;
            font-size: 17px;
        }

        .dialog-description {
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 11px;
        }

        .dialog textarea {
            width: 100%;
            min-height: 95px;
            resize: vertical;
            padding: 10px;
            border: 1px solid #3c4554;
            border-radius: 8px;
            outline: none;
            color: white;
            background: #0c0f15;
        }

        .dialog textarea:focus {
            border-color: var(--gold);
        }

        .dialog-error {
            display: none;
            margin-top: 7px;
            color: #fda4af;
            font-size: 10px;
        }

        .dialog-error.show {
            display: block;
        }

        .dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 17px;
        }

        .dialog-actions button {
            min-width: 90px;
        }

        .footer {
            padding: 12px;
            color: #687181;
            text-align: center;
            font-size: 10px;
        }

        @media(max-width: 850px) {
            .stats {
                grid-template-columns: repeat(3, minmax(0,1fr));
            }

            .detail-grid {
                grid-template-columns: repeat(2, minmax(0,1fr));
            }
        }

        @media(max-width: 560px) {
            .container {
                padding: 11px;
            }

            .heading h1 {
                font-size: 17px;
            }

            .heading-logo {
                width: 40px;
                height: 40px;
            }

            .heading-tag {
                display: none;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .stat {
                min-height: 68px;
            }

            .stat strong {
                font-size: 23px;
            }

            .panel {
                padding: 10px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-item.full {
                grid-column: auto;
            }

            .search-row {
                flex-direction: column;
            }

            .search-count {
                min-height: 32px;
            }
        }

/* ==========================================
   SIMASHTER - KPI CARDS PREMIUM EFFECT
   ========================================== */

.stat {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 91px;
    padding: 14px 16px;
    border: 1px solid rgba(255,255,255,.09);
    border-left: 4px solid var(--accent);
    border-radius: 11px;
    background:
        linear-gradient(
            120deg,
            rgba(255,255,255,.045),
            transparent 65%
        ),
        #171b25;
    box-shadow:
        0 5px 15px rgba(0,0,0,.12),
        inset 0 1px 0 rgba(255,255,255,.035);
    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease,
        background .35s ease;
    animation: kpiEntrance .65s cubic-bezier(.2,.8,.2,1) both;
}

.stat:nth-child(1) {
    animation-delay: .08s;
}

.stat:nth-child(2) {
    animation-delay: .18s;
}

.stat:nth-child(3) {
    animation-delay: .28s;
}

/* Lingkaran dekoratif seperti KPI Data Siswa */
.stat::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 125px;
    height: 125px;
    top: -54px;
    right: -42px;
    border-radius: 50%;
    background: var(--accent);
    opacity: .11;
    transition:
        transform .5s ease,
        opacity .4s ease;
}

/* Lapisan cahaya dekoratif */
.stat::before {
    content: "";
    position: absolute;
    z-index: -1;
    top: 0;
    bottom: 0;
    left: 0;
    width: 4px;
    background: var(--accent);
    box-shadow: 0 0 12px var(--accent);
}

.stat:hover {
    transform: translateY(-5px);
    border-color: var(--accent);
    box-shadow:
        0 10px 28px rgba(0,0,0,.28),
        0 0 15px color-mix(in srgb, var(--accent) 16%, transparent);
}

.stat:hover::after {
    transform: scale(1.3);
    opacity: .18;
}

.stat strong {
    position: relative;
    z-index: 1;
    font-size: 27px;
    font-weight: 900;
    letter-spacing: -.7px;
    text-shadow: 0 0 15px color-mix(in srgb, var(--accent) 25%, transparent);
}

.stat small {
    position: relative;
    z-index: 1;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: .7px;
    color: #c3cad6;
}

.stat.pending {
    --accent: #facc15;
    background:
        linear-gradient(120deg, rgba(250,204,21,.09), transparent 75%),
        #171b25;
}

.stat.approved {
    --accent: #4ade80;
    background:
        linear-gradient(120deg, rgba(74,222,128,.15), transparent 75%),
        #14271f;
    border-color: rgba(74,222,128,.35);
}

.stat.rejected {
    --accent: #fb7185;
    background:
        linear-gradient(120deg, rgba(251,113,133,.12), transparent 75%),
        #291b28;
    border-color: rgba(251,113,133,.25);
}

@keyframes kpiEntrance {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


/* ==========================================
   TABLE - TANPA HORIZONTAL SCROLL
   ========================================== */

.table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
    border: 1px solid var(--line);
    border-radius: 9px;
}

#registrationTable {
    width: 100%;
    min-width: 0;
    table-layout: fixed;
    border-collapse: collapse;
}

#registrationTable th,
#registrationTable td {
    padding: 10px 7px;
    overflow-wrap: anywhere;
    word-break: normal;
}

#registrationTable th {
    white-space: normal;
    font-size: 9px;
    line-height: 1.4;
}

#registrationTable td {
    font-size: 10px;
    line-height: 1.45;
}

/* Proporsi delapan kolom */
#registrationTable th:nth-child(1),
#registrationTable td:nth-child(1) {
    width: 4%;
}

#registrationTable th:nth-child(2),
#registrationTable td:nth-child(2) {
    width: 18%;
}

#registrationTable th:nth-child(3),
#registrationTable td:nth-child(3) {
    width: 13%;
}

#registrationTable th:nth-child(4),
#registrationTable td:nth-child(4) {
    width: 15%;
}

#registrationTable th:nth-child(5),
#registrationTable td:nth-child(5) {
    width: 10%;
}

#registrationTable th:nth-child(6),
#registrationTable td:nth-child(6) {
    width: 12%;
}

#registrationTable th:nth-child(7),
#registrationTable td:nth-child(7) {
    width: 9%;
}

#registrationTable th:nth-child(8),
#registrationTable td:nth-child(8) {
    width: 19%;
}

/* Tombol tindakan lebih ringkas */
#registrationTable .action-buttons {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
}

#registrationTable .btn {
    min-width: 27px;
    min-height: 28px;
    padding: 5px 7px;
    font-size: 9px;
}

/* NIS panjang tetap bisa dibaca */
#registrationTable td:nth-child(3) {
    overflow-wrap: anywhere;
}

/* Detail tetap dapat dibaca */
#registrationTable .detail-box {
    max-width: 100%;
    overflow-wrap: anywhere;
}

/* Tampilan layar kecil */
@media(max-width: 700px) {
    .container {
        padding: 10px;
    }

    #registrationTable th,
    #registrationTable td {
        padding: 8px 4px;
        font-size: 9px;
    }

    #registrationTable .btn {
        min-width: 24px;
        padding: 4px 5px;
    }

    #registrationTable .student-name {
        font-size: 9px;
    }

    .stat {
        min-height: 75px;
    }
}

@media(prefers-reduced-motion: reduce) {
    .stat {
        animation: none;
        transition: none;
    }
}

    </style>
</head>

<body>

<main class="container">

    {{-- HEADER --}}
    <header class="heading">
        <img
            class="heading-logo"
            src="{{ asset('images/kepyar.png') }}"
            alt="Logo PSHT"
            onerror="this.style.display='none'"
        >

        <div>
            <h1>Verifikasi Pendaftaran Siswa</h1>
            <p>
                Sistem Informasi Manajemen SH Terate · PSHT Cabang Sleman
            </p>
        </div>

        <span class="heading-tag">ADMIN CABANG</span>
    </header>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Proses belum berhasil:</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- STATISTIK --}}
    <section class="stats">
        <article class="stat pending">
            <small>MENUNGGU VERIFIKASI</small>
            <strong>{{ number_format($students->total()) }}</strong>
        </article>

        <article class="stat approved">
            <small>DAFTAR TAMPILAN</small>
            <strong>{{ number_format($students->count()) }}</strong>
        </article>

        <article class="stat rejected">
            <small>HALAMAN AKTIF</small>
            <strong>{{ $students->currentPage() }}</strong>
        </article>
    </section>

    {{-- PENCARIAN --}}
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2 class="panel-title">Daftar Pendaftaran Siswa</h2>
                <p class="panel-description">
                    Periksa kelengkapan data sebelum memberikan keputusan.
                </p>
            </div>

            <span class="pending-label">
                {{ $students->total() }} PENDING
            </span>
        </div>

        <div class="search-row">
            <input
                type="search"
                id="studentSearch"
                class="search-input"
                placeholder="Cari nama siswa, NIS, Ranting, Rayon..."
                autocomplete="off"
            >

            <span class="search-count" id="searchCount">
                {{ $students->count() }} data pada halaman ini
            </span>
        </div>
    </section>

    {{-- TABEL PENDAFTARAN --}}
    <section class="panel">

        <div class="panel-head">
            <div>
                <h2 class="panel-title">Permohonan Pendaftaran</h2>
                <p class="panel-description">
                    Hanya pendaftaran berstatus Pending yang ditampilkan.
                </p>
            </div>
        </div>

        <div class="table-wrap">
            <table id="registrationTable">

                <thead>
                    <tr>
                        <th style="width:4%">No.</th>
                        <th style="width:21%">Identitas Siswa</th>
                        <th style="width:12%">NIS</th>
                        <th style="width:15%">Wilayah</th>
                        <th style="width:12%">Tingkatan</th>
                        <th style="width:12%">Tanggal Daftar</th>
                        <th style="width:10%">Status</th>
                        <th style="width:14%">Tindakan</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($students as $index => $student)

                    @php
                        $unitName = $student->organizationalUnit?->unit_name ?? '-';
                        $rayonName = $student->rayon?->rayon_name ?? null;
                        $levelName = $student->currentLevel?->level_name ?? '-';
                        $periodName = $student->academicPeriod?->period_name ?? '-';
                        $searchText = implode(' ', [
                            $student->full_name,
                            $student->nis,
                            $unitName,
                            $rayonName,
                            $levelName,
                            $student->phone,
                        ]);
                    @endphp

                    <tr
                        class="student-row"
                        data-search="{{ strtolower($searchText) }}"
                    >

                        <td>{{ $students->firstItem() + $index }}</td>

                        <td>
                            <span class="student-name">
                                {{ $student->full_name }}
                            </span>

                            <span class="student-sub">
                                {{ $student->gender === 'MALE' ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </td>

                        <td>
                            <strong>{{ $student->nis ?: '-' }}</strong>
                        </td>

                        <td>
                            <strong>{{ $unitName }}</strong>

                            @if($rayonName)
                                <span class="student-sub">
                                    Rayon {{ $rayonName }}
                                </span>
                            @else
                                <span class="student-sub">Tanpa Rayon</span>
                            @endif
                        </td>

                        <td>
                            <span class="badge level-badge">
                                {{ $levelName }}
                            </span>
                        </td>

                        <td>
                            {{ $student->created_at?->format('d/m/Y') ?? '-' }}
                            <span class="student-sub">
                                {{ $student->created_at?->format('H:i') ?? '' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge badge-pending">
                                PENDING
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons">

                                <button
                                    type="button"
                                    class="btn btn-detail"
                                    onclick="toggleDetail({{ $student->id }})"
                                >
                                    Detail
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-approve"
                                    onclick="openDecision(
                                        {{ $student->id }},
                                        'approved',
                                        @js($student->full_name)
                                    )"
                                    title="Setujui pendaftaran"
                                >
                                    ✓
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-reject"
                                    onclick="openDecision(
                                        {{ $student->id }},
                                        'rejected',
                                        @js($student->full_name)
                                    )"
                                    title="Tolak pendaftaran"
                                >
                                    ✕
                                </button>

                            </div>
                        </td>

                    </tr>

                    {{-- DETAIL SISWA --}}
                    <tr
                        class="detail-row"
                        id="detail-{{ $student->id }}"
                    >
                        <td colspan="8">

                            <div class="detail-box">

                                <div class="panel-head">
                                    <strong>
                                        DETAIL DATA PENDAFTARAN
                                    </strong>

                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        onclick="toggleDetail({{ $student->id }})"
                                    >
                                        Tutup Detail
                                    </button>
                                </div>

                                <div class="detail-grid">

                                    <div class="detail-item">
                                        <small>Nama Lengkap</small>
                                        <strong>{{ $student->full_name }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>NIS</small>
                                        <strong>{{ $student->nis ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>NIK</small>
                                        <strong>{{ $student->nik ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Jenis Kelamin</small>
                                        <strong>
                                            {{ $student->gender === 'MALE' ? 'Laki-laki' : 'Perempuan' }}
                                        </strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Tempat, Tanggal Lahir</small>
                                        <strong>
                                            {{ $student->birth_place ?: '-' }},
                                            {{ $student->birth_date?->format('d-m-Y') ?? $student->birth_date ?? '-' }}
                                        </strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Weton</small>
                                        <strong>{{ $student->weton ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Agama</small>
                                        <strong>{{ $student->religion ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Pendidikan</small>
                                        <strong>{{ $student->education ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Pekerjaan</small>
                                        <strong>{{ $student->occupation ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Nomor Telepon</small>
                                        <strong>{{ $student->phone ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Email</small>
                                        <strong>{{ $student->email ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Tingkatan Sabuk</small>
                                        <strong>{{ $levelName }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Ranting / Komisariat</small>
                                        <strong>{{ $unitName }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Rayon</small>
                                        <strong>{{ $rayonName ?: '-' }}</strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Periode Akademik</small>
                                        <strong>{{ $periodName }}</strong>
                                    </div>

                                    <div class="detail-item full">
                                        <small>Alamat Lengkap</small>
                                        <strong>
                                            {{ $student->address ?: '-' }},
                                            Desa {{ $student->village ?: '-' }},
                                            Kecamatan {{ $student->district ?: '-' }},
                                            {{ $student->regency ?: '-' }},
                                            {{ $student->province ?: '-' }}
                                        </strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Akun Pengguna</small>
                                        <strong>
                                            {{ $student->user?->username ?? $student->user?->email ?? '-' }}
                                        </strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Status Akun</small>
                                        <strong>
                                            {{ strtoupper($student->user?->status ?? '-') }}
                                        </strong>
                                    </div>

                                    <div class="detail-item">
                                        <small>Tanggal Pendaftaran</small>
                                        <strong>
                                            {{ $student->created_at?->format('d-m-Y H:i') ?? '-' }}
                                        </strong>
                                    </div>

                                </div>

                            </div>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty">
                            <span class="empty-icon">✓</span>
                            <strong>Tidak Ada Pendaftaran Menunggu</strong>
                            Semua pendaftaran siswa sudah diproses atau belum ada pendaftaran baru.
                        </td>
                    </tr>

                @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="pagination">
            <span>
                Menampilkan
                {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }}
                dari {{ $students->total() }} pendaftaran
            </span>

            {{ $students->onEachSide(1)->links() }}
        </div>

    </section>

    <footer class="footer">
        © SIMASHTER — Sistem Informasi Manajemen SH Terate · PSHT Cabang Sleman
    </footer>

</main>


{{-- DIALOG KEPUTUSAN --}}
<div
    class="dialog-backdrop"
    id="decisionDialog"
    aria-hidden="true"
>
    <div
        class="dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="decisionTitle"
    >

        <h3 id="decisionTitle">Konfirmasi Verifikasi</h3>

        <p class="dialog-description" id="decisionDescription">
            Pastikan keputusan sudah benar.
        </p>

        <form
            id="decisionForm"
            method="POST"
            action=""
        >
            @csrf
            @method('PATCH')

            <input
                type="hidden"
                name="decision"
                id="decisionValue"
            >

            <div id="rejectNoteGroup" style="display:none">

                <label
                    for="reviewNote"
                    style="display:block;margin-bottom:7px;font-size:11px;font-weight:800"
                >
                    Alasan Penolakan
                    <span style="color:#fb7185">*</span>
                </label>

                <textarea
                    name="review_note"
                    id="reviewNote"
                    maxlength="2000"
                    placeholder="Tuliskan alasan penolakan secara jelas..."
                ></textarea>

                <div class="dialog-error" id="noteError">
                    Alasan penolakan wajib diisi.
                </div>

                <small style="display:block;margin-top:6px;color:#929aaa;font-size:9px">
                    Maksimal 2000 karakter.
                </small>

            </div>

            <div class="dialog-actions">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeDecision()"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn btn-approve"
                    id="submitDecision"
                >
                    Konfirmasi
                </button>

            </div>

        </form>

    </div>
</div>


<script>
    // =====================================
    // DETAIL PENDAFTARAN
    // =====================================

    function toggleDetail(id) {
        const row = document.getElementById('detail-' + id);

        if (!row) return;

        row.classList.toggle('open');
    }


    // =====================================
    // PENCARIAN LANGSUNG
    // =====================================

    const searchInput = document.getElementById('studentSearch');
    const searchCount = document.getElementById('searchCount');

    searchInput?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        const rows = document.querySelectorAll('.student-row');
        let visible = 0;

        rows.forEach(function (row) {
            const content = row.dataset.search || '';
            const matched = content.includes(keyword);

            row.style.display = matched ? '' : 'none';

            const detailId = row.querySelector('[onclick]');

            if (!matched && detailId) {
                const idMatch = detailId.getAttribute('onclick')
                    ?.match(/\d+/);

                if (idMatch) {
                    const detail = document.getElementById('detail-' + idMatch[0]);
                    detail?.classList.remove('open');
                }
            }

            if (matched) visible++;
        });

        if (searchCount) {
            searchCount.textContent = visible + ' data ditemukan';
        }
    });


    // =====================================
    // DIALOG KEPUTUSAN VERIFIKASI
    // =====================================

    const decisionDialog = document.getElementById('decisionDialog');
    const decisionForm = document.getElementById('decisionForm');
    const decisionValue = document.getElementById('decisionValue');
    const decisionTitle = document.getElementById('decisionTitle');
    const decisionDescription = document.getElementById('decisionDescription');
    const rejectNoteGroup = document.getElementById('rejectNoteGroup');
    const reviewNote = document.getElementById('reviewNote');
    const noteError = document.getElementById('noteError');
    const submitDecision = document.getElementById('submitDecision');

    function openDecision(id, decision, studentName) {

        const routeTemplate = @json(
            route('dashboard.admin-cabang.siswa.verification.update', ['student' => '__STUDENT__'])
        );

        decisionForm.action = routeTemplate.replace(
            '__STUDENT__',
            encodeURIComponent(id)
        );

        decisionValue.value = decision;

        reviewNote.value = '';
        noteError.classList.remove('show');

        if (decision === 'approved') {

            decisionTitle.textContent = 'Setujui Pendaftaran Siswa?';

            decisionDescription.textContent =
                'Anda akan menyetujui pendaftaran ' +
                studentName +
                '. Akun dan status siswa akan diaktifkan.';

            rejectNoteGroup.style.display = 'none';

            reviewNote.required = false;

            submitDecision.textContent = 'Ya, Setujui';
            submitDecision.className = 'btn btn-approve';

        } else {

            decisionTitle.textContent = 'Tolak Pendaftaran Siswa?';

            decisionDescription.textContent =
                'Pendaftaran ' +
                studentName +
                ' akan ditolak. Tuliskan alasan penolakan.';

            rejectNoteGroup.style.display = 'block';

            reviewNote.required = true;

            submitDecision.textContent = 'Ya, Tolak';
            submitDecision.className = 'btn btn-reject';
        }

        decisionDialog.classList.add('open');
        decisionDialog.setAttribute('aria-hidden', 'false');
    }


    function closeDecision() {

        decisionDialog.classList.remove('open');
        decisionDialog.setAttribute('aria-hidden', 'true');

        decisionForm.reset();

        noteError.classList.remove('show');
    }


    // =====================================
    // VALIDASI ALASAN PENOLAKAN
    // =====================================

    decisionForm?.addEventListener('submit', function (event) {

        if (decisionValue.value === 'rejected') {

            if (!reviewNote.value.trim()) {

                event.preventDefault();

                noteError.classList.add('show');

                reviewNote.focus();

                return;
            }
        }

        submitDecision.disabled = true;
        submitDecision.textContent = 'Memproses...';
    });


    reviewNote?.addEventListener('input', function () {
        if (this.value.trim()) {
            noteError.classList.remove('show');
        }
    });


    // Tutup dialog jika klik area luar.
    // Tidak memengaruhi modal workspace dashboard induk.
    decisionDialog?.addEventListener('click', function (event) {
        if (event.target === decisionDialog) {
            closeDecision();
        }
    });

</script>

</body>
</html>
