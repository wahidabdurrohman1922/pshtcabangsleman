<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') | SIMASHTER</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #101116;
            --surface: #191b23;
            --surface-2: #20232d;
            --text: #f4f4f6;
            --muted: #a3a6b2;
            --accent: #d62828;
            --accent-2: #ffb700;
            --sidebar-width: 260px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, "Segoe UI", sans-serif;
        }

        .app-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            padding: 25px 18px;
            background: var(--surface);
            border-right: 1px solid rgba(255,255,255,.07);
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            margin-bottom: 25px;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--accent), #8e1010);
            color: white;
            font-weight: 900;
            border-radius: 12px;
        }

        .brand strong {
            display: block;
            font-size: 17px;
            letter-spacing: 1px;
        }

        .brand small {
            color: var(--muted);
            font-size: 10px;
        }

        .sidebar-label {
            color: #858895;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 12px 10px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 6px;
            border-radius: 9px;
            color: #c8cad2;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(214,40,40,.15);
            color: white;
        }

        .sidebar-link.active {
            border-left: 3px solid var(--accent);
        }

        .sidebar-link .menu-icon {
            width: 22px;
            text-align: center;
            color: var(--accent-2);
        }

        .sidebar-footer {
            position: absolute;
            bottom: 22px;
            left: 25px;
            color: #858895;
            font-size: 10px;
            line-height: 1.7;
        }

        .app-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .app-topbar {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 30px;
            background: var(--surface);
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .page-heading {
            font-weight: 700;
            font-size: 17px;
            margin: 0;
        }

        .page-subheading {
            color: var(--muted);
            font-size: 11px;
            margin: 4px 0 0;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 700;
        }

        .profile-role {
            color: var(--muted);
            font-size: 10px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--accent);
            color: white;
            font-weight: 800;
        }

        .app-content {
            padding: 30px;
        }

        .app-content .card {
            background: var(--surface);
            color: var(--text);
            border: 1px solid rgba(255,255,255,.07) !important;
            border-radius: 13px;
        }

        .app-content .text-muted {
            color: var(--muted) !important;
        }

        .app-content .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text);
            --bs-table-border-color: rgba(255,255,255,.08);
        }

        .app-content .form-control,
        .app-content .form-select {
            background: var(--surface-2);
            color: var(--text);
            border-color: rgba(255,255,255,.12);
        }

        .app-content .form-control::placeholder {
            color: #858895;
        }

        .app-content .btn-warning {
            background: var(--accent-2);
            border-color: var(--accent-2);
            color: #171717;
        }

        .app-content h2,
        .app-content h3,
        .app-content h4 {
            color: var(--text);
        }

        @media (max-width: 768px) {
            .app-sidebar {
                width: 220px;
                transform: translateX(-100%);
                transition: transform .25s;
            }

            .app-sidebar.open {
                transform: translateX(0);
            }

            .app-main {
                margin-left: 0;
            }

            .app-topbar {
                padding: 14px 18px;
            }

            .app-content {
                padding: 18px 12px;
            }
        }
    </style>
</head>

<body>

@php
    $currentUser = auth()->user();
    $userName = $currentUser->display_name ?? $currentUser->name;
    $roleName = $currentUser->role->display_name
        ?? $currentUser->role->name
        ?? 'Administrator';
@endphp

<aside class="app-sidebar" id="appSidebar">
    <div class="brand">
        <div class="brand-mark">SH</div>
        <div>
            <strong>SIMASHTER</strong>
            <small>PSHT CABANG SLEMAN</small>
        </div>
    </div>

    <div class="sidebar-label">Menu Utama</div>

    <a href="{{ route('dashboard.admin-cabang.index') }}"
       class="sidebar-link">
        <span class="menu-icon">⌂</span>
        Dashboard
    </a>

    <div class="sidebar-label">Sistem</div>

    <a href="{{ route('dashboard.admin-cabang.admin-ranting.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.admin-cabang.admin-ranting.*') ? 'active' : '' }}">
        <span class="menu-icon">♙</span>
        Manajemen Akun
    </a>

    <div class="sidebar-footer">
        SIMASHTER v1.0<br>
        © 2026 KOMINFO PSHT Cabang Sleman
    </div>
</aside>

<div class="app-main">

    <header class="app-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-md-none"
                    type="button"
                    onclick="document.getElementById('appSidebar').classList.toggle('open')">
                ☰
            </button>

            <div>
                <h1 class="page-heading">@yield('page-heading', 'Dashboard Admin Cabang')</h1>
                <p class="page-subheading">Pusat Kendali Administrasi PSHT Cabang Sleman</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block">
                <div class="profile-name">{{ $userName }}</div>
                <div class="profile-role">{{ $roleName }}</div>
            </div>

            <div class="profile-avatar">
                {{ strtoupper(substr($userName, 0, 1)) }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="app-content">
        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>