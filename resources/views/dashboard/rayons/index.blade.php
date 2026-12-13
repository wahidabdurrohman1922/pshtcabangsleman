<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Manajemen Rayon | SIMASHTER</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
            --accent-2: #f3b61f;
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
            --accent-2: #d99b12;
            --shadow: 0 18px 50px rgba(25,35,60,.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font: inherit;
        }

        .app {
            min-height: 100vh;
        }

        .topbar {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 5%;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-symbol {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            color: white;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            background: linear-gradient(145deg, #e13b3b, #8e151b);
            border-radius: 13px;
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-sub {
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: .7px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-link, .theme-button {
            padding: 10px 14px;
            color: var(--text);
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 12px;
            cursor: pointer;
        }

        .main {
            width: min(1440px, 100%);
            margin: auto;
            padding: 32px 5%;
        }

        .breadcrumb {
            margin-bottom: 22px;
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb a:hover {
            color: var(--accent-2);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(22px, 3vw, 29px);
            font-weight: 800;
        }

        .page-description {
            margin-top: 7px;
            color: var(--muted);
            font-size: 13px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border: 0;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .button:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .button-primary {
            color: white;
            background: linear-gradient(100deg, #d62828, #941b26);
            box-shadow: 0 7px 20px rgba(190,30,40,.2);
        }

        .button-secondary {
            color: var(--text);
            background: var(--surface-3);
            border: 1px solid var(--border);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            padding: 20px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-value {
            margin-top: 9px;
            font-family: 'Manrope', sans-serif;
            font-size: 30px;
            font-weight: 800;
        }

        .stat-note {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .content-card {
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px;
            border-bottom: 1px solid var(--border);
        }

        .card-title {
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .card-subtitle {
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .search-form {
            display: flex;
            gap: 8px;
            width: min(100%, 430px);
        }

        .search-input {
            width: 100%;
            min-width: 0;
            padding: 11px 13px;
            color: var(--text);
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            font-size: 12px;
        }

        .search-input:focus {
            border-color: var(--accent);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th, td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }

        th {
            color: var(--muted);
            background: var(--surface-2);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        tbody tr:hover {
            background: var(--surface-2);
        }

        .rayon-name {
            font-weight: 700;
        }

        .rayon-code {
            display: inline-block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-active {
            color: #54d69a;
            background: rgba(46,180,120,.12);
        }

        .status-inactive {
            color: #f0b65c;
            background: rgba(220,155,30,.12);
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-link, .action-delete {
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
        }

        .action-link {
            color: #75baff;
            background: rgba(60,140,220,.12);
        }

        .action-delete {
            color: #ff8585;
            background: rgba(220,50,50,.12);
            border: 0;
            cursor: pointer;
        }

        .delete-form {
            display: inline;
        }

        .empty-state {
            padding: 55px 20px;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
            line-height: 1.8;
        }

        .empty-icon {
            display: block;
            margin-bottom: 12px;
            font-size: 32px;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 12px;
        }

        .alert-success {
            color: #65d6a0;
            background: rgba(46,180,120,.1);
        }

        .alert-error {
            color: #ff9292;
            background: rgba(220,50,50,.1);
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 17px 20px;
        }

        .pagination-info {
            color: var(--muted);
            font-size: 11px;
        }

        .pagination nav {
            display: flex;
            gap: 5px;
        }

        .pagination nav a,
        .pagination nav span {
            display: inline-block;
            min-width: 32px;
            padding: 8px 10px;
            color: var(--text);
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 7px;
            text-align: center;
            font-size: 11px;
        }

        .pagination nav span[aria-current="page"] {
            color: white;
            background: var(--accent);
        }

        .pagination nav span[aria-disabled="true"] {
            opacity: .4;
        }

        .footer {
            padding: 28px 0 10px;
            color: var(--muted);
            text-align: center;
            font-size: 10px;
        }

        @media(max-width: 650px) {
            .topbar {
                padding: 13px 4%;
            }

            .main {
                padding: 23px 4%;
            }

            .brand-sub {
                font-size: 8px;
            }

            .top-link {
                font-size: 10px;
                padding: 9px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-value {
                font-size: 24px;
            }

            .card-header {
                align-items: stretch;
            }

            .search-form {
                width: 100%;
            }
        }

        @media(max-width: 400px) {
            .brand-name {
                font-size: 13px;
            }

            .brand-symbol {
                width: 37px;
                height: 37px;
            }

            .page-heading .button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="app">

    <header class="topbar">
        <div class="brand">
            <div class="brand-symbol">SH</div>
            <div>
                <div class="brand-name">SIMASHTER</div>
                <div class="brand-sub">PSHT CABANG SLEMAN</div>
            </div>
        </div>

        <div class="top-actions">
            <a href="{{ route('dashboard.admin-cabang.index') }}" class="top-link">
                ← Dashboard
            </a>
            <button type="button" class="theme-button" id="themeButton">
                ◐ Tema
            </button>
        </div>
    </header>

    <main class="main">

        <div class="breadcrumb">
            <a href="{{ route('dashboard.admin-cabang.index') }}">Dashboard</a>
            &nbsp; / &nbsp; Wilayah Organisasi
            &nbsp; / &nbsp; <strong>Data Rayon</strong>
        </div>

        <div class="page-heading">
            <div>
                <h1 class="page-title">Manajemen Data Rayon</h1>
                <p class="page-description">
                    Kelola data Rayon dan hubungan dengan Ranting induk PSHT Cabang Sleman.
                </p>
            </div>

            <a href="{{ route('dashboard.admin-cabang.rayons.create') }}"
               class="button button-primary">
                + Tambah Rayon
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                ⚠ {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="stats">
            <article class="stat-card">
                <div class="stat-label">Total Rayon</div>
                <div class="stat-value">
                    {{ number_format($rayons->total(), 0, ',', '.') }}
                </div>
                <div class="stat-note">Jumlah hasil data Rayon</div>
            </article>

            <article class="stat-card">
                <div class="stat-label">Rayon Aktif</div>
                <div class="stat-value">
                    {{ number_format($totalRayonAktif, 0, ',', '.') }}
                </div>
                <div class="stat-note">Seluruh Rayon dengan status aktif</div>
            </article>
        </section>

        <section class="content-card">

            <div class="card-header">
                <div>
                    <h2 class="card-title">Daftar Data Rayon</h2>
                    <p class="card-subtitle">
                        Data Rayon beserta Ranting induk dan jumlah siswanya.
                    </p>
                </div>

                <form action="{{ route('dashboard.admin-cabang.rayons.index') }}"
                      method="GET"
                      class="search-form">

                    <input
                        type="search"
                        name="search"
                        class="search-input"
                        placeholder="Cari nama, kode Rayon, atau Ranting..."
                        value="{{ $search ?? '' }}"
                    >

                    <button type="submit" class="button button-primary">
                        Cari
                    </button>

                    @if(!empty($search))
                        <a href="{{ route('dashboard.admin-cabang.rayons.index') }}"
                           class="button button-secondary">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Data Rayon</th>
                            <th>Ranting Induk</th>
                            <th>Ketua Rayon</th>
                            <th>Jumlah Siswa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($rayons as $index => $rayon)
                        <tr>
                            <td>
                                {{ $rayons->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="rayon-name">
                                    {{ $rayon->rayon_name }}
                                </div>
                                <span class="rayon-code">
                                    {{ $rayon->rayon_code }}
                                </span>
                            </td>

                            <td>
                                {{ $rayon->organizationalUnit?->unit_name ?? 'Belum terhubung' }}
                            </td>

                            <td>
                                {{ $rayon->chairperson ?: '-' }}
                            </td>

                            <td>
                                {{ number_format($rayon->students_count, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($rayon->status === 'active')
                                    <span class="status status-active">Aktif</span>
                                @else
                                    <span class="status status-inactive">Tidak Aktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">
                                    <a
                                        href="{{ route('dashboard.admin-cabang.rayons.edit', $rayon) }}"
                                        class="action-link">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('dashboard.admin-cabang.rayons.destroy', $rayon) }}"
                                        method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Yakin ingin menghapus Rayon {{ $rayon->rayon_name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <span class="empty-icon">⌂</span>

                                    <strong>Belum ada data Rayon</strong>

                                    <p>
                                        @if(!empty($search))
                                            Tidak ditemukan data yang cocok dengan pencarian "{{ $search }}".
                                        @else
                                            Data Rayon belum tersedia. Silakan tambahkan Rayon pertama.
                                        @endif
                                    </p>

                                    @if(empty($search))
                                        <br>
                                        <a href="{{ route('dashboard.admin-cabang.rayons.create') }}"
                                           class="button button-primary">
                                            + Tambah Rayon
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($rayons->hasPages())
                <div class="pagination">
                    <div class="pagination-info">
                        Menampilkan {{ $rayons->firstItem() }}–{{ $rayons->lastItem() }}
                        dari {{ $rayons->total() }} data
                    </div>

                    {{ $rayons->links() }}
                </div>
            @endif

        </section>

        <footer class="footer">
            © 2026 SIMASHTER — KOMINFO PSHT Cabang Sleman
        </footer>

    </main>
</div>

<script>
    const themeButton = document.getElementById('themeButton');

    function applyTheme(theme) {
        const selectedTheme = ['dark', 'light', 'color'].includes(theme)
            ? theme
            : 'dark';

        document.documentElement.dataset.theme = selectedTheme;
        localStorage.setItem('simashter-theme', selectedTheme);

        const labels = {
            dark: '◐ Gelap',
            light: '☀ Terang',
            color: '✿ Full Color'
        };

        themeButton.textContent = labels[selectedTheme];
    }

    const savedTheme = localStorage.getItem('simashter-theme') || 'dark';
    applyTheme(savedTheme);

    themeButton.addEventListener('click', () => {
        const themes = ['dark', 'light', 'color'];
        const current = document.documentElement.dataset.theme;
        const nextIndex = (themes.indexOf(current) + 1) % themes.length;

        applyTheme(themes[nextIndex]);
    });
</script>

</body>
</html>