<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Manajemen Periode Akademik | SIMASHTER</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            color-scheme: dark;
            --bg: #101116;
            --surface: #191b23;
            --surface-2: #20232d;
            --surface-3: #292d39;
            --text: #f4f4f6;
            --muted: #999eae;
            --border: rgba(255,255,255,.08);
            --accent: #d62828;
            --gold: #f3b61f;
            --shadow: 0 18px 50px rgba(0,0,0,.18);
        }

        html[data-theme="light"] {
            color-scheme: light;
            --bg: #f2f4f8;
            --surface: #fff;
            --surface-2: #f7f8fb;
            --surface-3: #eceff5;
            --text: #202331;
            --muted: #747b8d;
            --border: rgba(20,25,40,.09);
            --accent: #bd2026;
            --gold: #d99b12;
            --shadow: 0 18px 50px rgba(25,35,60,.08);
        }

        html[data-theme="color"] {
            color-scheme: dark;
            --bg: #111126;
            --surface: #1d1b3b;
            --surface-2: #28234b;
            --surface-3: #36305d;
            --text: #f7f3ff;
            --muted: #b9b1d5;
            --border: rgba(210,190,255,.13);
            --accent: #ec3d68;
            --gold: #f6bd45;
            --shadow: 0 18px 50px rgba(0,0,0,.25);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            transition: background .3s, color .3s;
        }

        button, a {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .main {
            width: min(1080px, 100%);
            margin: auto;
            padding: 18px 22px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            background: var(--surface);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 19px 21px;
            margin-bottom: 13px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 17px;
            background:
                radial-gradient(circle at 85% 15%, rgba(243,182,31,.2), transparent 25%),
                linear-gradient(115deg, #771c27, #251821 70%, #171721);
            box-shadow: var(--shadow);
        }

        .hero::after {
            content: "1448";
            position: absolute;
            right: 25px;
            top: 5px;
            color: rgba(255,255,255,.045);
            font-family: 'Manrope', sans-serif;
            font-size: 100px;
            font-weight: 800;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-heading {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            align-items: start;
            gap: 24px;
            margin-bottom: 16px;
        }

        .hero-label-row {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 2px;
        }

        .status-pulse {
            color: #baffd5;
            background: rgba(22, 210, 112, .16);
            border: 1px solid rgba(70, 255, 153, .48);
            box-shadow: 0 0 10px rgba(35, 255, 132, .13);
            animation: activeGlow 2.2s ease-in-out infinite;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: #39ff91;
            box-shadow: 0 0 7px rgba(57, 255, 145, .9);
            animation: dotPulse 1.8s ease-in-out infinite;
        }

        @keyframes activeGlow {
            0%, 100% {
                border-color: rgba(70, 255, 153, .35);
                box-shadow: 0 0 6px rgba(35, 255, 132, .10);
            }
            50% {
                border-color: rgba(70, 255, 153, .85);
                box-shadow: 0 0 15px rgba(35, 255, 132, .30);
            }
        }

        @keyframes dotPulse {
            0%, 100% {
                opacity: .72;
                transform: scale(.88);
            }
            50% {
                opacity: 1;
                transform: scale(1.12);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .status-pulse,
            .status-dot {
                animation: none;
            }
        }

        .hero-system-note {
            position: relative;
            z-index: 1;
            padding: 13px 15px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 12px;
            background: rgba(15,15,22,.24);
            backdrop-filter: blur(8px);
        }

        .hero-system-note strong {
            display: block;
            margin-bottom: 6px;
            color: #ffd66f;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .hero-system-note p {
            margin: 0;
            color: rgba(255,255,255,.78);
            font-size: 10px;
            line-height: 1.6;
        }

        .hero-label {
            display: inline-block;
            padding: 6px 10px;
            margin-bottom: 13px;
            color: #ffe6a1;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 30px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .hero h2 {
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: clamp(25px, 3vw, 32px);
            font-weight: 800;
        }

        .hero p {
            max-width: 600px;
            margin-top: 7px;
            color: rgba(255,255,255,.75);
            font-size: 11px;
            line-height: 1.55;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.active {
            color: #65dfa2;
            background: rgba(35,180,105,.12);
            border: 1px solid rgba(35,180,105,.2);
        }

        .status.inactive {
            color: var(--muted);
            background: var(--surface-2);
            border: 1px solid var(--border);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0,1fr));
            gap: 10px;
            margin-bottom: 13px;
        }

        .stat-card {
            padding: 12px 13px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            animation: rise .5s both;
        }

        .stat-label {
            color: var(--muted);
            font-size: 10px;
        }

        .stat-value {
            margin-top: 7px;
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .stat-note {
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
        }

        .panel {
            margin-bottom: 13px;
            padding: 14px 15px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 11px;
        }

        .panel-header h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 800;
        }

        .panel-header p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 12px;
        }

        .info-item {
            padding: 10px 11px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .info-item span {
            display: block;
            color: var(--muted);
            font-size: 10px;
        }

        .info-item strong {
            display: block;
            margin-top: 5px;
            font-size: 12px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            padding: 9px 10px;
            color: var(--muted);
            background: var(--surface-2);
            text-align: left;
            font-size: 10px;
            font-weight: 700;
        }

        td {
            padding: 10px 10px;
            border-bottom: 1px solid var(--border);
            font-size: 11px;
        }

        tbody tr:hover {
            background: var(--surface-2);
        }

        .period-name {
            font-weight: 800;
            font-family: 'Manrope', sans-serif;
        }

        .empty {
            padding: 35px 15px;
            color: var(--muted);
            text-align: center;
            font-size: 11px;
            line-height: 1.8;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 12px;
            color: var(--muted);
            font-size: 10px;
        }

        .pagination nav {
            display: flex;
            gap: 5px;
        }

        .pagination nav span,
        .pagination nav a {
            display: inline-block;
            padding: 7px 10px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--surface-2);
        }

        .pagination nav span[aria-current="page"] {
            color: white;
            background: var(--accent);
        }

        .notice {
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid rgba(243,182,31,.2);
            border-radius: 11px;
            background: rgba(243,182,31,.07);
            color: var(--text);
            font-size: 11px;
            line-height: 1.7;
        }

        .notice strong {
            color: var(--gold);
        }

        .footer {
            padding: 22px 0;
            color: var(--muted);
            text-align: center;
            font-size: 10px;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media(max-width: 950px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0,1fr));
            }
        }

        @media(max-width: 600px) {
            .main {
                padding: 15px 12px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .actions {
                width: 100%;
            }

            .btn {
                flex: 1;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0,1fr));
                gap: 9px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-value {
                font-size: 19px;
            }

            .hero {
                padding: 17px 15px;
            }
            .hero-heading {
                grid-template-columns: 1fr;
                gap: 12px;
                margin-bottom: 12px;
            }

            .hero::after {
                font-size: 65px;
                right: 8px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 12px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }

/* DETAIL INFORMASI PERIODE */
.period-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 13px;
}

.period-detail-item {
    padding: 10px 11px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 12px;
    background: rgba(255,255,255,.07);
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.period-detail-item span {
    color: rgba(255,255,255,.65);
    font-size: 11px;
}

.period-detail-item strong {
    color: #fff;
    font-size: 12px;
    font-weight: 700;
}

@media (max-width: 600px) {
    .period-detail-grid {
        grid-template-columns: 1fr;
    }
}

    
/* MONITORING SINKRONISASI */
.sync-status{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:30px;font-size:10px;font-weight:800;letter-spacing:.3px}
.sync-status.success{color:#65dfa2;background:rgba(35,180,105,.12);border:1px solid rgba(35,180,105,.25)}
.sync-status.failed{color:#ff8b8b;background:rgba(214,40,40,.12);border:1px solid rgba(214,40,40,.25)}
.sync-status.running{color:#ffd66f;background:rgba(243,182,31,.12);border:1px solid rgba(243,182,31,.25)}
.sync-status.unknown{color:var(--muted);background:var(--surface-2);border:1px solid var(--border)}
.sync-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
.sync-summary-item{min-width:0;padding:11px 12px;background:var(--surface-2);border:1px solid var(--border);border-radius:10px}
.sync-summary-item span{display:block;color:var(--muted);font-size:10px}
.sync-summary-item strong{display:block;margin-top:6px;font-size:12px;overflow-wrap:anywhere}
.sync-message{margin-top:11px;padding:11px 12px;border:1px solid var(--border);border-radius:10px;background:var(--surface-2);color:var(--muted);font-size:11px;line-height:1.6;overflow-wrap:anywhere}
.sync-error{margin-top:8px;padding:10px 12px;border:1px solid rgba(214,40,40,.25);border-radius:10px;background:rgba(214,40,40,.08);color:#ffaaaa;font-size:10px;line-height:1.6;white-space:pre-wrap;overflow-wrap:anywhere}
.sync-table-status{display:inline-flex;align-items:center;padding:5px 8px;border-radius:20px;font-size:9px;font-weight:800}
.sync-table-status.success{color:#65dfa2;background:rgba(35,180,105,.12)}
.sync-table-status.failed{color:#ff8b8b;background:rgba(214,40,40,.12)}
.sync-table-status.running{color:#ffd66f;background:rgba(243,182,31,.12)}
@media(max-width:950px){.sync-summary{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.sync-summary{grid-template-columns:1fr 1fr}}

    </style>
</head>

<body>

<main class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">
                SIMASHTER / Dashboard Admin Cabang / Periode Akademik
            </div>

            <h1 class="page-title">Manajemen Periode Akademik</h1>

            <p class="page-subtitle">
                Pengelolaan periode pendidikan siswa PSHT Cabang Sleman
            </p>
        </div>


    </header>

    @if(session('success'))
        <div class="notice">
            <strong>Berhasil:</strong> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="notice">
            <strong>Perhatian:</strong> {{ session('error') }}
        </div>
    @endif

    @if($activePeriod)

        <section class="hero">
            <div class="hero-heading">
                <div class="hero-content">
                    <div class="hero-label-row">
                        <div class="hero-label">
                            ✦ Periode Akademik Aktif
                        </div>

                        <span class="status active status-pulse">
                            <span class="status-dot"></span>
                            AKTIF
                        </span>
                    </div>

                    <h2>{{ $activePeriod->period_name }}</h2>

                    <p>
                        Periode pendidikan PSHT Cabang Sleman berdasarkan
                        kalender Hijriah Islamic Umm al-Qura.
                        Pergantian periode dikelola secara otomatis oleh sistem.
                    </p>
                </div>

                <aside class="hero-system-note">
                    <strong>Informasi Sistem</strong>
                    <p>
                        Periode akademik disinkronkan otomatis berdasarkan
                        kalender Hijriah Umm al-Qura. Riwayat periode tetap
                        tersimpan dan tidak dapat dihapus dari halaman ini.
                        Tanggal kegiatan pengesahan diatur secara terpisah.
                    </p>
                </aside>
            </div>

            <div class="period-detail-grid">

    <div class="period-detail-item">
        <span>Tahun Hijriah</span>
        <strong>
            {{ $activePeriod->hijri_year_start ?? '-' }}
            H –
            {{ $activePeriod->hijri_year_end ?? '-' }} H
        </strong>
    </div>

    <div class="period-detail-item">
        <span>Tanggal Mulai Periode</span>
        <strong>
            {{ $activePeriod->start_date
                ? $activePeriod->start_date->locale('id')->translatedFormat('d F Y')
                : 'Belum ditentukan' }}
        </strong>
    </div>

    <div class="period-detail-item">
        <span>Tanggal Akhir Periode</span>
        <strong>
            {{ $activePeriod->end_date
                ? $activePeriod->end_date->locale('id')->translatedFormat('d F Y')
                : 'Belum ditentukan' }}
        </strong>
    </div>

    <div class="period-detail-item">
        <span>Batas Evaluasi Usia</span>
        <strong>
            {{ $activePeriod->age_cutoff_date
                ? $activePeriod->age_cutoff_date->locale('id')->translatedFormat('d F Y')
                : 'Belum ditentukan' }}
        </strong>
    </div>

    <div class="period-detail-item">
        <span>Prediksi 1 Muharram Awal</span>
        <strong>
            {{ $activePeriod->predicted_start_date
                ? $activePeriod->predicted_start_date->locale('id')->translatedFormat('d F Y')
                : 'Belum tersedia' }}
        </strong>
    </div>

    <div class="period-detail-item">
        <span>Prediksi 1 Muharram Akhir</span>
        <strong>
            {{ $activePeriod->predicted_end_date
                ? $activePeriod->predicted_end_date->locale('id')->translatedFormat('d F Y')
                : 'Belum tersedia' }}
        </strong>
    </div>

</div>

</div>
</section>

    @else

        <section class="hero">
            <div class="hero-content">
                <div class="hero-label">Periode Akademik</div>
                <h2>Belum Ada Periode Aktif</h2>
                <p>
                    Belum ditemukan periode akademik aktif.
                    Periksa proses sinkronisasi sistem.
                </p>
            </div>
        </section>

    @endif

    <section class="stats">

        <article class="stat-card">
            <div class="stat-label">Jumlah Periode Tersimpan</div>
            <div class="stat-value">{{ $periods->total() }}</div>
            <div class="stat-note">Seluruh riwayat periode</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Tahun Hijriah Awal</div>
            <div class="stat-value">
                {{ $activePeriod?->hijri_year_start ?? '—' }}
            </div>
            <div class="stat-note">Awal periode aktif</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Tahun Hijriah Akhir</div>
            <div class="stat-value">
                {{ $activePeriod?->hijri_year_end ?? '—' }}
            </div>
            <div class="stat-note">Akhir periode aktif</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Status Sinkronisasi Terakhir</div>
            <div class="stat-value" style="font-size:18px">
                @if(!$latestSyncLog)
                    Belum ada
                @elseif($latestSyncLog->status === 'success')
                    <span style="color:#65dfa2">Berhasil</span>
                @elseif($latestSyncLog->status === 'failed')
                    <span style="color:#ff8b8b">Gagal</span>
                @elseif($latestSyncLog->status === 'running')
                    <span style="color:#ffd66f">Berjalan</span>
                @else
                    Tidak diketahui
                @endif
            </div>
            <div class="stat-note">Berdasarkan catatan proses terakhir</div>
        </article>

    </section>


    <section class="panel">
        <div class="panel-header">
            <div>
                <h3>Monitoring Sinkronisasi</h3>
                <p>Status dan catatan eksekusi sinkronisasi periode akademik</p>
            </div>
            @if($latestSyncLog)
                @php
                    $latestStatus = $latestSyncLog->status;
                    $latestStatusLabel = match($latestStatus) {
                        'success' => 'BERHASIL',
                        'failed' => 'GAGAL',
                        'running' => 'SEDANG BERJALAN',
                        default => strtoupper($latestStatus),
                    };
                    $latestStatusClass = in_array($latestStatus, ['success', 'failed', 'running'], true) ? $latestStatus : 'unknown';
                @endphp
                <span class="sync-status {{ $latestStatusClass }}">{{ $latestStatusLabel }}</span>
            @else
                <span class="sync-status unknown">BELUM ADA LOG</span>
            @endif
        </div>

        @if($latestSyncLog)
            @php
                $syncDuration = ($latestSyncLog->started_at && $latestSyncLog->finished_at)
                    ? abs($latestSyncLog->started_at->diffInSeconds($latestSyncLog->finished_at))
                    : null;
            @endphp
            <div class="sync-summary">
                <div class="sync-summary-item">
                    <span>Waktu Mulai</span>
                    <strong>{{ $latestSyncLog->started_at ? $latestSyncLog->started_at->timezone(config('app.timezone'))->locale('id')->translatedFormat('d F Y, H:i:s') . ' WIB' : 'Belum tercatat' }}</strong>
                </div>
                <div class="sync-summary-item">
                    <span>Waktu Selesai</span>
                    <strong>{{ $latestSyncLog->finished_at ? $latestSyncLog->finished_at->timezone(config('app.timezone'))->locale('id')->translatedFormat('d F Y, H:i:s') . ' WIB' : ($latestSyncLog->status === 'running' ? 'Masih berjalan' : 'Tidak tercatat') }}</strong>
                </div>
                <div class="sync-summary-item">
                    <span>Durasi Proses</span>
                    <strong>{{ $syncDuration !== null ? $syncDuration . ' detik' : '—' }}</strong>
                </div>
                <div class="sync-summary-item">
                    <span>Periode Diproses</span>
                    <strong>{{ $latestSyncLog->academicPeriod?->period_name ?? 'Tidak diketahui' }}</strong>
                </div>
            </div>
            <div class="sync-message">
                <strong style="color:var(--text)">Keterangan:</strong>
                {{ $latestSyncLog->message ?? 'Tidak ada keterangan.' }}
            </div>
            @if($latestSyncLog->error_details)
                <div class="sync-error"><strong>Detail Kesalahan:</strong>
                    {{ $latestSyncLog->error_details }}
                </div>
            @endif
        @else
            <div class="empty">
                Belum ada riwayat sinkronisasi yang tercatat. Data monitoring akan muncul setelah perintah
                <strong>academic-period:sync</strong> dijalankan.
            </div>
        @endif
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h3>Riwayat Sinkronisasi</h3>
                <p>Maksimal 10 percobaan sinkronisasi terakhir</p>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th><th>Waktu Mulai</th><th>Waktu Selesai</th>
                        <th>Periode</th><th>Durasi</th><th>Status</th><th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($syncLogs as $index => $syncLog)
                        @php
                            $logDuration = ($syncLog->started_at && $syncLog->finished_at)
                                ? abs($syncLog->started_at->diffInSeconds($syncLog->finished_at))
                                : null;
                            $logStatusClass = in_array($syncLog->status, ['success', 'failed', 'running'], true) ? $syncLog->status : 'unknown';
                            $logStatusLabel = match($syncLog->status) {
                                'success' => 'SUCCESS',
                                'failed' => 'FAILED',
                                'running' => 'RUNNING',
                                default => strtoupper($syncLog->status),
                            };
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $syncLog->started_at ? $syncLog->started_at->timezone(config('app.timezone'))->format('d-m-Y H:i:s') : '—' }}</td>
                            <td>{{ $syncLog->finished_at ? $syncLog->finished_at->timezone(config('app.timezone'))->format('d-m-Y H:i:s') : '—' }}</td>
                            <td class="period-name">{{ $syncLog->academicPeriod?->period_name ?? '—' }}</td>
                            <td>{{ $logDuration !== null ? $logDuration . ' detik' : '—' }}</td>
                            <td><span class="sync-table-status {{ $logStatusClass }}">{{ $logStatusLabel }}</span></td>
                            <td style="white-space:normal;min-width:180px;max-width:280px">
                                {{ $syncLog->message ?? '—' }}
                                @if($syncLog->error_details)
                                    <details style="margin-top:5px">
                                        <summary style="color:#ff8b8b;cursor:pointer">Lihat detail error</summary>
                                        <div class="sync-error">{{ $syncLog->error_details }}</div>
                                    </details>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty">Belum ada riwayat sinkronisasi.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">

        <div class="panel-header">
            <div>
                <h3>Riwayat Periode Akademik</h3>
                <p>Daftar seluruh periode yang tersimpan di database</p>
            </div>
        </div>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Periode</th>
                        <th>Tahun Hijriah</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Akhir</th>
                        <th>Batas Usia</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($periods as $index => $period)

                        <tr>
                            <td>
                                {{ $periods->firstItem() + $index }}
                            </td>

                            <td class="period-name">
                                {{ $period->period_name }}
                            </td>

                            <td>
                                {{ $period->hijri_year_start ?? '—' }}
                                –
                                {{ $period->hijri_year_end ?? '—' }}
                            </td>

                            <td>
                                {{ $period->start_date?->format('d-m-Y') ?? '—' }}
                            </td>

                            <td>
                                {{ $period->end_date?->format('d-m-Y') ?? '—' }}
                            </td>

                            <td>
                                {{ $period->age_cutoff_date?->format('d-m-Y') ?? '—' }}
                            </td>

                            <td>
                                @if($period->is_active)
                                    <span class="status active">● Aktif</span>
                                @else
                                    <span class="status inactive">Arsip</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    Belum ada data periode akademik.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="pagination">
            <span>
                Menampilkan {{ $periods->firstItem() ?? 0 }}
                – {{ $periods->lastItem() ?? 0 }}
                dari {{ $periods->total() }} periode
            </span>

            {{ $periods->links() }}
        </div>

    </section>

    <footer class="footer">
        Copyright © SIMASHTER — KOMINFO PSHT Sleman || By: @wahid.abdur.rohman 2026
    </footer>
</main>
</body>
</html>
