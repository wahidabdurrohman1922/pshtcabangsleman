<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMASHTER') | PSHT Cabang Sleman 2026</title>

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
            --sidebar-width: 270px;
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
            padding: 5px 8px 25px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            margin-bottom: 22px;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            display: block;
            flex: 0 0 44px;
            object-fit: contain;
            object-position: center;
        }

        .brand strong { display: block; font-size: 17px; letter-spacing: 1px; }
        .brand small { color: var(--muted); font-size: 10px; }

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

        .sidebar-link.active { border-left: 3px solid var(--accent); }
        .menu-icon { width: 22px; text-align: center; color: var(--accent-2); }

        .sidebar-footer {
            position: absolute;
            bottom: 22px;
            left: 25px;
            color: #858895;
            font-size: 10px;
            line-height: 1.7;
        }

        .app-main { margin-left: var(--sidebar-width); min-height: 100vh; }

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

        .page-heading { font-weight: 700; font-size: 17px; margin: 0; }
        .page-subheading { color: var(--muted); font-size: 11px; margin: 4px 0 0; }
        .profile-name { font-size: 12px; font-weight: 700; }
        .profile-role { color: var(--muted); font-size: 10px; }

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

        .app-content { padding: 30px; }

        .app-content .card {
            background: var(--surface);
            color: var(--text);
            border: 1px solid rgba(255,255,255,.07) !important;
            border-radius: 13px;
        }

        .app-content .text-muted { color: var(--muted) !important; }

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

        .app-content .form-control::placeholder { color: #858895; }

        .app-content .btn-warning {
            background: var(--accent-2);
            border-color: var(--accent-2);
            color: #171717;
        }

        .app-content h2,
        .app-content h3,
        .app-content h4 { color: var(--text); }


/* SIDEBAR SUBMENU */
.sidebar-menu-group {
    margin-bottom: 6px;
}

.sidebar-toggle {
    width: 100%;
    border: none;
    background: transparent;
    text-align: left;
    cursor: pointer;
}

.sidebar-toggle:focus {
    outline: none;
    box-shadow: none;
}

.menu-arrow {
    margin-left: auto;
    font-size: 15px;
    transition: transform .2s ease;
}

.sidebar-toggle[aria-expanded="true"] .menu-arrow {
    transform: rotate(180deg);
}

.sidebar-submenu {
    padding: 5px 0 5px 16px;
    margin-left: 12px;
    border-left: 1px solid rgba(255,255,255,.12);
}

.sidebar-sublink {
    padding: 10px 12px;
    font-size: 12px;
    margin-bottom: 3px;
}

.sidebar-sublink .menu-icon {
    width: 18px;
    font-size: 13px;
}

.sidebar-sublink.active {
    background: rgba(214,40,40,.15);
    border-left: 3px solid var(--accent);
    color: white;
}

        @media (max-width: 768px) {
            .app-sidebar {
                width: 250px;
                transform: translateX(-100%);
                transition: transform .25s;
            }

            .app-sidebar.open { transform: translateX(0); }
            .app-main { margin-left: 0; }
            .app-topbar { padding: 14px 18px; }
            .app-content { padding: 18px 12px; }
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
        <img
            src="{{ asset('images/logopsht.png') }}"
            alt="Logo PSHT"
            class="brand-mark"
            width="44"
            height="44"
        >
        <div>
            <strong>SIMASHTER</strong>
            <small>PSHT CABANG SLEMAN</small>
        </div>
    </div>

    <!-- MENU UTAMA -->
    <div class="sidebar-label">Menu Utama</div>

    <a href="{{ route('dashboard.admin-cabang.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.admin-cabang.index') ? 'active' : '' }}">
        <span class="menu-icon">⌂</span>
        Dashboard
    </a>

    <!-- SISTEM -->
    <div class="sidebar-label">Sistem</div>

    <a href="{{ route('dashboard.admin-cabang.admin-ranting.index') }}"
       class="sidebar-link {{ request()->routeIs('dashboard.admin-cabang.admin-ranting.*') ? 'active' : '' }}">
        <span class="menu-icon">♙</span>
        Manajemen Akun
    </a>

    <!-- KEGIATAN DAN AGENDA -->
    <div class="sidebar-label">Administrasi Cabang</div>

    <div class="sidebar-menu-group">

        <button type="button"
                class="sidebar-link sidebar-toggle
                {{ request()->routeIs('dashboard.admin-cabang.agenda.*') ? 'active' : '' }}"
                data-bs-toggle="collapse"
                data-bs-target="#menuAgenda"
                aria-expanded="{{ request()->routeIs('dashboard.admin-cabang.agenda.*') ? 'true' : 'false' }}">

            <span class="menu-icon">▣</span>
            <span class="flex-grow-1">Kegiatan & Agenda</span>
            <span class="menu-arrow">⌄</span>
        </button>

        <div class="collapse {{ request()->routeIs('dashboard.admin-cabang.agenda.*') ? 'show' : '' }}"
             id="menuAgenda">

            <div class="sidebar-submenu">

                <a href="{{ route('dashboard.admin-cabang.agenda.index') }}"
                   class="sidebar-link sidebar-sublink
                   {{ request()->routeIs('dashboard.admin-cabang.agenda.index') || request()->routeIs('dashboard.admin-cabang.agenda.create') || request()->routeIs('dashboard.admin-cabang.agenda.edit') || request()->routeIs('dashboard.admin-cabang.agenda.show') ? 'active' : '' }}">

                    <span class="menu-icon">◷</span>
                    Agenda Cabang
                </a>

                <a href="{{ route('dashboard.admin-cabang.agenda.calendar') }}"
                   class="sidebar-link sidebar-sublink
                   {{ request()->routeIs('dashboard.admin-cabang.agenda.calendar') ? 'active' : '' }}">

                    <span class="menu-icon">▦</span>
                    Kalender Kegiatan
                </a>

            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="sidebar-footer">
        SIMASHTER v1.0<br>
        Copyright © SIMASHTER PSHT Cabang Sleman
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
                <h1 class="page-heading">@yield('page-heading', 'Dashboard SUPER ADMIN')</h1>
                <p class="page-subheading">Pusat Kendali Administrasif PSHT Cabang Sleman</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block">
                <div class="profile-name">{{ $userName }}</div>
                <div class="profile-role">{{ $roleName }}</div>
            </div>

            <div class="profile-avatar">{{ strtoupper(substr($userName, 0, 1)) }}</div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">Keluar</button>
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
