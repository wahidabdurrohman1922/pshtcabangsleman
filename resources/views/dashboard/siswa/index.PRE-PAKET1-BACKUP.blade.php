<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa | SIMASHTER</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #0b0d10;
            color: #f1f1f1;
        }

        .header {
            background: #15191e;
            border-bottom: 1px solid #292e35;
            padding: 20px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .brand span {
            color: #f4c430;
        }

        .header a {
            text-decoration: none;
            color: #f4c430;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .container {
            max-width: 1500px;
            margin: auto;
            padding: 30px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #8f969f;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat {
            background: #15191e;
            border: 1px solid #292e35;
            border-radius: 12px;
            padding: 22px;
        }

        .stat small {
            color: #9ba2aa;
        }

        .stat h2 {
            margin-top: 12px;
            font-size: 30px;
        }

        .stat:nth-child(2) h2 {
            color: #4ade80;
        }

        .stat:nth-child(3) h2 {
            color: #f4c430;
        }

        .panel {
            background: #15191e;
            border: 1px solid #292e35;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .panel-title {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr repeat(4, 1fr);
            gap: 12px;
        }

        input, select {
            width: 100%;
            padding: 12px 14px;
            background: #0b0d10;
            border: 1px solid #343a42;
            border-radius: 7px;
            color: #f1f1f1;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #f4c430;
        }

        select option {
            background: #15191e;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            background: #f4c430;
            color: #111;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .button:hover {
            background: #d9ad20;
        }

        .button-secondary {
            background: #292e35;
            color: #f1f1f1;
        }

        .button-secondary:hover {
            background: #3a414a;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #292e35;
            text-align: left;
            font-size: 13px;
        }

        th {
            color: #f4c430;
            background: #1c2229;
            font-weight: bold;
            white-space: nowrap;
        }

        td {
            color: #d8dce1;
        }

        tbody tr:hover {
            background: #1c2229;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-active {
            background: rgba(74, 222, 128, .12);
            color: #4ade80;
        }

        .badge-pending {
            background: rgba(244, 196, 48, .12);
            color: #f4c430;
        }

        .badge-other {
            background: rgba(148, 163, 184, .12);
            color: #cbd5e1;
        }

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #8f969f;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: rgba(74, 222, 128, .12);
            border: 1px solid rgba(74, 222, 128, .3);
            color: #4ade80;
        }

        .alert-error {
            background: rgba(248, 113, 113, .12);
            border: 1px solid rgba(248, 113, 113, .3);
            color: #f87171;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination a,
        .pagination span {
            color: #f4c430;
            text-decoration: none;
            padding: 7px 11px;
            border: 1px solid #343a42;
            border-radius: 5px;
            display: inline-block;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #707984;
            font-size: 12px;
            border-top: 1px solid #292e35;
        }

        @media(max-width: 1000px) {
            .filters {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .header {
                padding: 18px;
            }

            .container {
                padding: 18px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .heading h1 {
                font-size: 23px;
            }

            .header-right {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="brand">
        SIMAS<span>HTER</span>
    </div>

    <div class="header-right">
        <a href="{{ route('dashboard.admin-cabang.index') }}">
            Dashboard
        </a>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Keluar
        </a>

        <form id="logout-form"
              action="{{ route('logout') }}"
              method="POST"
              style="display:none;">
            @csrf
        </form>
    </div>
</header>

<main class="container">

    <section class="heading">
        <h1>Manajemen Data Siswa</h1>
        <p>
            Sistem Informasi Manajemen Anggota SH Terate
            Cabang Sleman - Yogyakarta
        </p>
    </section>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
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

        <div class="stat">
            <small>Total Seluruh Siswa</small>
            <h2>{{ number_format($totalSiswa) }}</h2>
        </div>

        <div class="stat">
            <small>Siswa Aktif</small>
            <h2>{{ number_format($totalAktif) }}</h2>
        </div>

        <div class="stat">
            <small>Menunggu Persetujuan</small>
            <h2>{{ number_format($totalPending) }}</h2>
        </div>

    </section>

    <section class="panel">

        <h2 class="panel-title">Filter dan Pencarian Siswa</h2>

        <form action="{{ route('dashboard.admin-cabang.siswa.index') }}"
              method="GET">

            <div class="filters">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama, NIS, atau nomor telepon..."
                    value="{{ request('search') }}"
                >

                <select name="unit_id">
                    <option value="">Semua Ranting / Komisariat</option>

                    @foreach($units as $unit)
                        <option
                            value="{{ $unit->id }}"
                            @selected(request('unit_id') == $unit->id)
                        >
                            {{ $unit->unit_name }}
                        </option>
                    @endforeach
                </select>

                <select name="rayon_id">
                    <option value="">Semua Rayon</option>

                    @foreach($rayons as $rayon)
                        <option
                            value="{{ $rayon->id }}"
                            @selected(request('rayon_id') == $rayon->id)
                        >
                            {{ $rayon->rayon_name }}
                        </option>
                    @endforeach
                </select>

                <select name="level_id">
                    <option value="">Semua Tingkat</option>

                    @foreach($levels as $level)
                        <option
                            value="{{ $level->id }}"
                            @selected(request('level_id') == $level->id)
                        >
                            {{ $level->level_name }}
                        </option>
                    @endforeach
                </select>

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Aktif
                    </option>
                    <option value="pending" @selected(request('status') === 'pending')>
                        Pending
                    </option>
                </select>

            </div>

            <div style="display:flex; gap:10px; margin-top:15px; flex-wrap:wrap;">
                <button type="submit" class="button">
                    Terapkan Filter
                </button>

                <a href="{{ route('dashboard.admin-cabang.siswa.index') }}"
                   class="button button-secondary">
                    Reset
                </a>
            </div>

        </form>

    </section>

    <section class="panel">

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:20px;">

            <h2 class="panel-title" style="margin-bottom:0;">
                Daftar Siswa
            </h2>

            <a href="{{ route('dashboard.admin-cabang.siswa.create') }}"
               class="button">
                + Tambah Siswa
            </a>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Ranting / Komisariat</th>
                        <th>Rayon</th>
                        <th>Tingkat</th>
                        <th>Periode</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $index => $student)

                        <tr>

                            <td>
                                {{ $students->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>{{ $student->full_name }}</strong>
                            </td>

                            <td>
                                {{ $student->nis ?? '-' }}
                            </td>

                            <td>
                                {{ $student->organizationalUnit?->unit_name ?? '-' }}
                            </td>

                            <td>
                                {{ $student->rayon?->rayon_name ?? '-' }}
                            </td>

                            <td>
                                {{ $student->currentLevel?->level_name ?? '-' }}
                            </td>

                            <td>
                                {{ $student->academicPeriod?->period_name ?? '-' }}
                            </td>

                            <td>
                                @if($student->status === 'active')
                                    <span class="badge badge-active">
                                        Aktif
                                    </span>
                                @elseif($student->status === 'pending')
                                    <span class="badge badge-pending">
                                        Pending
                                    </span>
                                @else
                                    <span class="badge badge-other">
                                        {{ ucfirst($student->status) }}
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada data siswa yang ditemukan lurr
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $students->links() }}
        </div>

    </section>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} SIMASHTER -
    Sistem Informasi Manajemen Anggota SH Terate
    Cabang Sleman
</footer>

</body>
</html>
