	<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Admin Cabang | SIMASHTER</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap');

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
            --accent-2: #ffb700;
            --sidebar: rgba(20,21,28,.94);
            --shadow: 0 18px 50px rgba(0,0,0,.18);
            --sidebar-width: 270px;
            --sidebar-mini: 82px;
        }

        html[data-theme="light"] {
            color-scheme: light;
            --bg: #f2f4f8;
            --surface: #ffffff;
            --surface-2: #f7f8fb;
            --surface-3: #eceff5;
            --text: #202331;
            --muted: #747b8d;
            --border: rgba(20,25,40,.09);
            --accent: #bd2026;
            --accent-2: #d99b12;
            --sidebar: rgba(255,255,255,.94);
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
            --accent-2: #f6bd45;
            --sidebar: rgba(25,20,55,.95);
            --shadow: 0 18px 50px rgba(0,0,0,.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 95px;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            transition: background .35s ease, color .35s ease;
        }

        button, a {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* APP LAYOUT */

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            width: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            padding: 22px 15px 15px;
            overflow: hidden;
            color: var(--text);
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            transition:
                width .45s cubic-bezier(.22,1,.36,1),
                transform .45s cubic-bezier(.22,1,.36,1),
                background .3s ease;
        }

        .main {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            padding: 28px 34px 24px;
            transform-origin: left center;
            transition:
                margin-left .45s cubic-bezier(.22,1,.36,1),
                transform .45s cubic-bezier(.22,1,.36,1);
        }

        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-mini);
        }

        body.sidebar-collapsed .main {
            margin-left: var(--sidebar-mini);
        }

        body.sidebar-collapsed .brand-copy,
        body.sidebar-collapsed .menu-label,
        body.sidebar-collapsed .section-label,
        body.sidebar-collapsed .nav-arrow,
        body.sidebar-collapsed .nav-badge,
        body.sidebar-collapsed .sidebar-footer-copy,
        body.sidebar-collapsed .profile-copy,
        body.sidebar-collapsed .submenu {
            display: none !important;
        }

        body.sidebar-collapsed .brand {
            justify-content: center;
            padding-inline: 0;
        }

        body.sidebar-collapsed .nav-link,
        body.sidebar-collapsed .nav-parent,
        body.sidebar-collapsed .profile-button {
            justify-content: center;
            padding-inline: 0;
        }

        body.sidebar-collapsed .nav-icon {
            margin: 0;
        }

        body.sidebar-collapsed .nav-link,
        body.sidebar-collapsed .nav-parent {
            position: relative;
        }

        body.sidebar-collapsed .nav-link::after,
        body.sidebar-collapsed .nav-parent::after {
            content: attr(data-tooltip);
            position: absolute;
            left: calc(100% + 15px);
            top: 50%;
            z-index: 200;
            transform: translateY(-50%) translateX(-5px);
            opacity: 0;
            pointer-events: none;
            white-space: nowrap;
            padding: 9px 12px;
            color: #fff;
            background: #22232c;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 8px;
            font-size: 12px;
            box-shadow: var(--shadow);
            transition: .2s ease;
        }

        body.sidebar-collapsed .nav-link:hover::after,
        body.sidebar-collapsed .nav-parent:hover::after {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }

        body.sidebar-collapsed .nav-link.active::before {
            left: -15px;
        }

        body.sidebar-collapsed .sidebar-bottom {
            align-items: center;
        }

        /* BRAND */

/* BRAND COLLAPSE BUTTON */
.brand {
    position: relative;
    padding-right: 42px;
}

.brand-toggle {
    position: absolute;
    right: 5px;
    top: 10px;
    width: 30px;
    height: 30px;
    display: grid;
    place-items: center;
    color: var(--muted);
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 8px;
    opacity: .8;
    transition: .25s ease;
}

.brand-toggle:hover {
    color: white;
    background: var(--accent);
}

body.sidebar-collapsed .brand {
    justify-content: center;
    padding-right: 0;
}

body.sidebar-collapsed .brand-toggle {
    right: -2px;
    top: -5px;
    opacity: 0;
    pointer-events: none;
}

body.sidebar-collapsed .brand:hover .brand-toggle {
    opacity: 1;
    pointer-events: auto;
}

body.sidebar-collapsed .brand-symbol {
    cursor: pointer;
}

        .brand {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 2px 46px 24px 8px;
            border-bottom: 1px solid var(--border);
            min-height: 70px;
        }

        .brand-symbol {
            flex: 0 0 43px;
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
            background: linear-gradient(145deg, #e13b3b, #8e151b);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 13px;
            box-shadow: 0 7px 22px rgba(190,25,35,.28);
        }

        .brand-copy {
            min-width: 0;
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            letter-spacing: 1.4px;
            font-size: 17px;
        }

        .brand-sub {
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
            letter-spacing: 1px;
        }

        /* NAVIGATION */

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 18px 0;
            scrollbar-width: thin;
            scrollbar-color: var(--surface-3) transparent;
        }

        .section-label {
            padding: 12px 12px 8px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .nav-group {
            margin-bottom: 13px;
        }

        .nav-link,
        .nav-parent {
            position: relative;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 44px;
            padding: 10px 12px;
            margin: 3px 0;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: var(--muted);
            text-align: left;
            font-size: 13px;
            font-weight: 500;
            transition:
                color .25s ease,
                background .25s ease,
                transform .3s cubic-bezier(.22,1,.36,1);
        }

        .nav-link:hover,
        .nav-parent:hover {
            color: var(--text);
            background: var(--surface-2);
            transform: translateX(3px);
        }

        .nav-link.active,
        .nav-parent.active {
            color: white;
            background: linear-gradient(100deg, rgba(196,35,43,.95), rgba(145,24,34,.65));
            box-shadow: 0 7px 22px rgba(190,30,40,.18);
        }

        .nav-link.active::before,
        .nav-parent.active::before {
            content: "";
            position: absolute;
            left: -15px;
            top: 9px;
            bottom: 9px;
            width: 3px;
            border-radius: 0 5px 5px 0;
            background: var(--accent-2);
        }

        .nav-icon {
            flex: 0 0 20px;
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .menu-label {
            flex: 1;
        }

        .nav-arrow {
            font-size: 11px;
            transition: transform .3s ease;
        }

        .nav-parent[aria-expanded="true"] .nav-arrow {
            transform: rotate(180deg);
        }

        .nav-badge {
            min-width: 20px;
            padding: 3px 6px;
            text-align: center;
            border-radius: 20px;
            color: white;
            background: var(--accent);
            font-size: 10px;
            font-weight: 700;
        }

        .submenu {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            transition:
                grid-template-rows .35s cubic-bezier(.22,1,.36,1),
                opacity .25s ease;
        }

        .submenu-inner {
            overflow: hidden;
            min-height: 0;
        }

        .nav-group.open .submenu {
            grid-template-rows: 1fr;
            opacity: 1;
        }

        .submenu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px 9px 47px;
            color: var(--muted);
            font-size: 12px;
            border-radius: 8px;
            transition: .2s ease;
        }

        .submenu a::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--muted);
            opacity: .5;
        }

        .submenu a:hover,
        .submenu a.active {
            color: var(--text);
            background: var(--surface-2);
        }

        .submenu a.active::before {
            background: var(--accent);
            opacity: 1;
        }

        /* SIDEBAR FOOTER */

        .sidebar-bottom {
            border-top: 1px solid var(--border);
            padding-top: 14px;
        }

        .profile-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            color: var(--text);
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 11px;
            text-align: left;
        }

        .avatar {
            flex: 0 0 35px;
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            color: white;
            background: linear-gradient(145deg, #c22c36, #70202d);
            border-radius: 10px;
            font-weight: 800;
        }

        .profile-copy {
            flex: 1;
            min-width: 0;
        }

        .profile-copy strong {
            display: block;
            font-size: 11px;
        }

        .profile-copy span {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .sidebar-footer-copy {
            padding: 12px 5px 0;
            color: var(--muted);
            text-align: center;
            font-size: 9px;
            line-height: 1.6;
        }

        /* TOPBAR */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .page-subtitle {
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .icon-button {
            position: relative;
            width: 41px;
            height: 41px;
            display: grid;
            place-items: center;
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 11px;
            font-size: 17px;
            transition: .25s ease;
        }

        .icon-button:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
            color: var(--accent);
        }

        .theme-button {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
            width: auto;
            font-size: 12px;
        }

        .theme-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--accent-2);
        }

        .hamburger {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
        }

        .hamburger span {
            width: 17px;
            height: 2px;
            background: currentColor;
            border-radius: 5px;
            transition: .3s ease;
        }

        .hamburger.is-open span:first-child {
            transform: translateY(7px) rotate(45deg);
        }

        .hamburger.is-open span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.is-open span:last-child {
            transform: translateY(-7px) rotate(-45deg);
        }

        .mobile-menu-button {
            display: none;
        }

        /* WELCOME HERO */

        .welcome {
            position: relative;
            overflow: hidden;
            min-height: 154px;
            display: flex;
            align-items: center;
            padding: 16px 20px;
            margin-bottom: 18px;
            animation: heroReveal .9s cubic-bezier(.2,.75,.25,1) both;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 19px;
            background:
                radial-gradient(circle at 85% 20%, rgba(242,184,58,.22), transparent 25%),
                radial-gradient(circle at 75% 100%, rgba(225,45,60,.32), transparent 35%),
                linear-gradient(115deg, #771c27, #251821 65%, #171721);
            box-shadow: 0 18px 45px rgba(0,0,0,.14);
        }

        .welcome-layout {
            position: relative;
            z-index: 1;
            width: 100%;
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(245px, .8fr);
            align-items: center;
            gap: 22px;
        }

        .welcome-prep {
            padding: 14px 16px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 14px;
            background: rgba(15,15,22,.32);
            backdrop-filter: blur(8px);
            animation: heroReveal .75s .2s both;
        }

        .welcome-prep-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: rgba(255,255,255,.78);
            font-size: 10px;
        }

        .welcome-prep-label {
            color: #ffe6a1;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .welcome-prep-value {
            margin-top: 8px;
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: 32px;
            line-height: 1.1;
            font-weight: 800;
        }

        .welcome-prep-note {
            margin-top: 5px;
            color: rgba(255,255,255,.68);
            font-size: 9px;
            line-height: 1.45;
        }

        .welcome::after {
            content: "SH";
            position: absolute;
            right: 6%;
            top: -52px;
            color: rgba(255,255,255,.045);
            font-family: 'Manrope', sans-serif;
            font-size: clamp(100px, 14vw, 175px);
            font-weight: 800;
            line-height: 1;
            pointer-events: none;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 620px;
        }

        .welcome-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 9px;
            margin-bottom: 9px;
            color: #ffe6a1;
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 30px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .welcome h1 {
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: clamp(21px, 2.1vw, 27px);
            font-weight: 800;
            letter-spacing: -.7px;
            margin-bottom: 7px;
        }

        .welcome p {
            max-width: 650px;
            color: rgba(255,255,255,.76);
            font-size: 11px;
            line-height: 1.6;
        }

        /* CONTENT */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 29px 0 15px;
        }

        .section-heading h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .section-heading span {
            color: var(--muted);
            font-size: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            padding: 19px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: transform .3s ease, border-color .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(214,40,40,.45);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 19px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: white;
            background: linear-gradient(145deg, #c62c35, #751a26);
            font-size: 17px;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: linear-gradient(145deg, #d49b25, #91610f);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: linear-gradient(145deg, #347eaa, #1c496c);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: linear-gradient(145deg, #328b67, #1b5945);
        }

        .stat-caption {
            color: var(--muted);
            font-size: 11px;
        }

        .stat-value {
            font-family: 'Manrope', sans-serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .stat-foot {
            margin-top: 7px;
            color: var(--muted);
            font-size: 10px;
        }

        .levels-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
        }

        .level-card {
            padding: 17px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            transition: .25s ease;
        }

        .level-card:hover {
            transform: translateY(-3px);
            border-color: var(--accent);
        }

        .level-top {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 15px;
        }

        .level-color {
            width: 11px;
            height: 28px;
            border-radius: 5px;
            background: #e9e9e9;
            border: 1px solid rgba(0,0,0,.12);
        }

        .level-card:nth-child(2) .level-color { background: #e6a3ad; }
        .level-card:nth-child(3) .level-color { background: #21844b; }
        .level-card:nth-child(4) .level-color { background: #eee; }

        .level-name {
            font-size: 12px;
            font-weight: 700;
        }

        .level-number {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
        }

        .level-note {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 16px;
        }

        .panel {
            min-width: 0;
            padding: 21px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-header h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 13px;
            font-weight: 800;
        }

        .panel-tag {
            padding: 5px 9px;
            color: var(--muted);
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 20px;
            font-size: 9px;
        }

        .chart-placeholder {
            min-height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            background:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 35px 35px;
            border: 1px dashed var(--border);
            border-radius: 11px;
            text-align: center;
            font-size: 11px;
        }

        .chart-placeholder strong {
            color: var(--text);
            font-size: 12px;
        }

        .placeholder-icon {
            font-size: 27px;
            opacity: .7;
        }

        .event-list {
            display: grid;
            gap: 11px;
        }

        .event-item {
            display: flex;
            gap: 12px;
            padding: 12px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .event-date {
            flex: 0 0 43px;
            height: 45px;
            display: grid;
            place-items: center;
            align-content: center;
            color: white;
            background: var(--accent);
            border-radius: 9px;
            font-size: 10px;
            font-weight: 800;
        }

        .event-date small {
            font-size: 8px;
            font-weight: 500;
        }

        .event-info strong {
            display: block;
            font-size: 11px;
        }

        .event-info span {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .empty-state {
            padding: 22px 10px;
            color: var(--muted);
            text-align: center;
            font-size: 11px;
            line-height: 1.8;
        }

        .empty-state .placeholder-icon {
            display: block;
            margin-bottom: 8px;
        }

        .announcement {
            display: flex;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid var(--border);
        }

        .announcement:last-child {
            border-bottom: 0;
        }

        .announcement-icon {
            flex: 0 0 34px;
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            color: var(--accent-2);
            background: var(--surface-2);
            border-radius: 9px;
        }

        .announcement strong {
            display: block;
            font-size: 11px;
        }

        .announcement p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .footer {
            padding: 28px 0 8px;
            color: var(--muted);
            text-align: center;
            font-size: 10px;
        }

        /* ANIMATION */

        @keyframes heroReveal {
            from {
                opacity: 0;
                transform: translateY(18px) scale(.985);
                filter: saturate(.65);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: saturate(1);
            }
        }

        @keyframes riseIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-in {
            animation: riseIn .65s both;
        }

        .section-heading {
            animation: riseIn .55s .16s both;
        }

        .stats-grid > *,
        .levels-grid > *,
        .feature-grid > * {
            animation: riseIn .7s both;
        }

        .stats-grid > *:nth-child(1),
        .levels-grid > *:nth-child(1) { animation-delay: .24s; }
        .feature-grid > *:nth-child(1) { animation-delay: .18s; }
        .feature-grid > *:nth-child(2) { animation-delay: .3s; }

        .stats-grid > *:nth-child(2),
        .levels-grid > *:nth-child(2) { animation-delay: .34s; }

        .stats-grid > *:nth-child(3),
        .levels-grid > *:nth-child(3) { animation-delay: .44s; }

        .stats-grid > *:nth-child(4),
        .levels-grid > *:nth-child(4) { animation-delay: .54s; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

        /* MOBILE OVERLAY */

        .backdrop {
            position: fixed;
            inset: 0;
            z-index: 90;
            background: rgba(0,0,0,.55);
            backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: .3s ease;
        }

        .backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        /* RESPONSIVE */

        @media(max-width: 1150px) {
            .stats-grid,
            .levels-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .welcome-layout {
                grid-template-columns: minmax(0, 1.2fr) minmax(220px, .8fr);
                gap: 14px;
            }
        }

        @media(max-width: 650px) {
            .welcome {
                padding: 18px;
            }

            .welcome-layout {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .welcome-prep {
                max-width: none;
            }
        }

        @media(max-width: 850px) {
            .sidebar {
                width: min(290px, 85vw);
                transform: translateX(-105%);
                box-shadow: var(--shadow);
            }

            body.mobile-sidebar-open .sidebar {
                transform: translateX(0);
            }

            .main,
            body.sidebar-collapsed .main {
                margin-left: 0;
                padding: 20px;
            }

            body.sidebar-collapsed .sidebar {
                width: min(290px, 85vw);
            }

            body.sidebar-collapsed .brand-copy,
            body.sidebar-collapsed .menu-label,
            body.sidebar-collapsed .section-label,
            body.sidebar-collapsed .nav-arrow,
            body.sidebar-collapsed .nav-badge,
            body.sidebar-collapsed .sidebar-footer-copy,
            body.sidebar-collapsed .profile-copy,
            body.sidebar-collapsed .submenu {
                display: revert !important;
            }

            body.sidebar-collapsed .brand {
                justify-content: flex-start;
                padding-inline: 8px;
            }

            body.sidebar-collapsed .nav-link,
            body.sidebar-collapsed .nav-parent,
            body.sidebar-collapsed .profile-button {
                justify-content: flex-start;
                padding-inline: 12px;
            }

            body.sidebar-collapsed .nav-icon {
                margin: 0;
            }

            .mobile-menu-button {
                display: grid;
            }

            .desktop-collapse {
                display: none;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 560px) {
            .main {
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
            }

            .page-title {
                font-size: 18px;
            }

            .theme-button .theme-text {
                display: none;
            }

            .welcome {
                padding: 25px 21px;
                min-height: 190px;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .stats-grid,
            .levels-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-value {
                font-size: 23px;
            }

            .section-heading h3 {
                font-size: 13px;
            }
        }



        /* CHART & LEVEL PROGRESS */
        .chart-summary {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; margin: 0 0 14px;
        }
        .chart-summary > div { display: grid; gap: 4px; }
        .chart-summary strong { color: var(--text); font-size: 11px; }
        .chart-summary span { color: var(--muted); font-size: 9px; }
        .chart-summary .chart-total {
            white-space: nowrap; padding: 6px 9px;
            color: var(--accent-2); background: var(--surface-2);
            border: 1px solid var(--border); border-radius: 20px;
            font-size: 10px; font-weight: 700;
        }
        .chart-canvas-wrap {
            position: relative; width: 100%; height: 245px;
        }
        .level-progress-meta {
            display: flex; justify-content: space-between; align-items: center;
            gap: 8px; margin-top: 14px; color: var(--muted); font-size: 9px;
        }
        .level-progress-meta strong { color: var(--text); font-size: 10px; }
        .progress-track {
            width: 100%; height: 7px; margin-top: 7px;
            overflow: hidden; background: var(--surface-3);
            border: 1px solid var(--border); border-radius: 20px;
        }
        .progress-fill {
            display: block; width: 0; height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--accent), var(--accent-2));
            box-shadow: 0 0 12px rgba(214,40,40,.25);
            transition: width 1.25s cubic-bezier(.22,1,.36,1);
        }
        .level-card:nth-child(2) .progress-fill {
            background: linear-gradient(90deg, #b96d7b, #e6a3ad);
        }
        .level-card:nth-child(3) .progress-fill {
            background: linear-gradient(90deg, #17633a, #36a86a);
        }
        .level-card:nth-child(4) .progress-fill {
            background: linear-gradient(90deg, #9da3ad, #f1f3f6);
        }
        @media(max-width: 560px) {
            .chart-canvas-wrap { height: 215px; }
            .chart-summary { align-items: flex-start; }
        }

        /* TOPBAR USER PROFILE */
        .user-profile { position: relative; }
        .user-profile-button {
            display: flex; align-items: center; gap: 10px;
            min-height: 43px; padding: 4px 10px 4px 5px;
            color: var(--text); background: var(--surface);
            border: 1px solid var(--border); border-radius: 13px;
            transition: .25s ease;
        }
        .user-profile-button:hover {
            border-color: var(--accent); transform: translateY(-2px);
        }
        .topbar-avatar {
            width: 35px; height: 35px; flex: 0 0 35px;
            overflow: hidden; display: grid; place-items: center;
            border-radius: 10px; background: linear-gradient(145deg,#c22c36,#70202d);
        }
        .topbar-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .avatar-fallback { color: #fff; font-weight: 800; font-size: 13px; }
        .user-profile-copy { display: grid; gap: 2px; text-align: left; }
        .user-profile-copy strong { max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 11px; }
        .user-profile-copy small { color: var(--muted); font-size: 9px; }
        .profile-chevron { color: var(--muted); font-size: 12px; }
        .profile-dropdown {
            position: absolute; top: calc(100% + 10px); right: 0; z-index: 300;
            width: 235px; padding: 12px; background: var(--surface);
            border: 1px solid var(--border); border-radius: 13px;
            box-shadow: var(--shadow); opacity: 0; visibility: hidden;
            transform: translateY(-7px); transition: .2s ease;
        }
        .profile-dropdown.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .profile-dropdown-heading { display: grid; gap: 4px; padding: 5px 7px 10px; }
        .profile-dropdown-heading strong { font-size: 12px; }
        .profile-dropdown-heading span { color: var(--muted); font-size: 10px; }
        .profile-dropdown-divider { height: 1px; background: var(--border); margin: 3px 0 8px; }
        .profile-dropdown form { margin: 0; }
        .profile-logout {
            width: 100%; display: flex; gap: 9px; align-items: center;
            padding: 10px; border: 0; border-radius: 8px;
            color: #ff7777; background: transparent; text-align: left; font-size: 11px;
        }
        .profile-logout:hover { background: var(--surface-2); }

        /* DASHBOARD MOTION EFFECTS */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-22px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes shimmer {
            0% { background-position: -500px 0; }
            100% { background-position: 500px 0; }
        }
        .welcome { animation: fadeInUp .7s both; }
        .section-heading { animation: fadeInUp .55s both; }
        .stat-card, .level-card, .panel, .event-item, .announcement {
            animation: fadeInUp .65s both;
        }
        .stats-grid > *:nth-child(1), .levels-grid > *:nth-child(1) { animation-delay: .04s; }
        .stats-grid > *:nth-child(2), .levels-grid > *:nth-child(2) { animation-delay: .10s; }
        .stats-grid > *:nth-child(3), .levels-grid > *:nth-child(3) { animation-delay: .16s; }
        .stats-grid > *:nth-child(4), .levels-grid > *:nth-child(4) { animation-delay: .22s; }
        .panel:nth-child(2) { animation-delay: .08s; }
        .panel:nth-child(3) { animation-delay: .14s; }
        .panel:nth-child(4) { animation-delay: .20s; }
        .chart-placeholder {
            position: relative; overflow: hidden;
            background-image: linear-gradient(100deg, transparent 20%, rgba(255,255,255,.055) 45%, transparent 70%),
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 600px 100%, 35px 35px, 35px 35px;
            animation: shimmer 2.8s linear infinite;
        }
        .stat-value, .level-number { font-variant-numeric: tabular-nums; }
        .stat-card, .level-card, .panel { will-change: transform; }
        .brand-toggle { cursor: pointer; }
        .brand-toggle-icon { font-size: 15px; line-height: 1; }
        @media(max-width: 560px) {
            .user-profile-copy, .profile-chevron { display: none; }
            .user-profile-button { padding: 4px; }
            .profile-dropdown { right: 0; }
        }

        @media(prefers-reduced-motion: reduce) {
            .progress-fill { transition: none !important; }

            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }


/* =====================================
   MODAL PERIODE PENDIDIKAN SIMASHTER
===================================== */

.academic-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;

    display: none;
    align-items: center;
    justify-content: center;

    /* Lapisan gelap transparan */
    background: rgba(5, 5, 15, 0.58);

    /* Efek blur dashboard di belakang popup */
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    /* Animasi transisi */
    opacity: 0;
    visibility: hidden;
    transition:
        opacity .3s ease,
        visibility .3s ease;
}

.academic-modal-overlay.active {
    display: flex;
    opacity: 1;
    visibility: visible;
}

.academic-modal {
    position: relative;
    z-index: 1;

    width: min(920px, calc(100vw - 40px));
    height: min(720px, calc(100vh - 40px));
    margin: auto;

    background: #11101f;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 18px;
    overflow: hidden;

    box-shadow: 0 25px 80px rgba(0,0,0,.5);

    animation: academicModalIn .25s ease;
}


.academic-modal-overlay.active {
    display: flex;
}

.academic-modal-overlay.active {
    display: flex;
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

.academic-modal {
    position: relative;
    width: min(920px, calc(100vw - 40px));
    height: min(720px, calc(100vh - 40px));
    margin: auto;
    background: #11101f;
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 25px 80px rgba(0,0,0,0.5);
    animation: academicModalIn .25s ease;
}

.academic-modal iframe {
    position: relative;
    z-index: 1;
    width: 100%;
    height: 100%;
    border: 0;
    display: block;
    background: #11101f;
}

@keyframes academicModalIn {
    from {
        opacity: 0;
        transform: translateY(15px) scale(.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

body.academic-modal-open {
    overflow: hidden;
}

.academic-modal {
    position: relative;
}

.academic-modal-close {
    position: absolute;
    top: 12px;
    right: 18px;
    z-index: 10;
    width: 36px;
    height: 36px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 10px;
    background: #3300ff;
    color: white;
    font-size: 25px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

.academic-modal-close:hover {
    background: #8a1a2b;
}

/* LOADING PERIODE AKADEMIK */
.academic-modal {
    position: relative;
}

.academic-loading {
    position: absolute;
    inset: 0;
    z-index: 4;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 18px;
    padding: 24px;
    background: #11101f;
    color: #eeeaf7;
    opacity: 1;
    visibility: visible;
    transition: opacity .3s ease, visibility .3s ease;
}

.academic-loading.hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

.academic-loading-ring {
    --progress: 0%;
    width: 112px;
    height: 112px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: conic-gradient(
        #d6b15e var(--progress),
        rgba(255,255,255,.12) var(--progress)
    );
    position: relative;
    transition: background .12s linear;
}

.academic-loading-ring::before {
    content: "";
    position: absolute;
    inset: 8px;
    border-radius: 50%;
    background: #11101f;
}

.academic-loading-percent {
    position: relative;
    z-index: 1;
    color: #f3d58b;
    font-size: 27px;
    line-height: 1;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.academic-loading-title {
    font-size: 15px;
    font-weight: 650;
    text-align: center;
}

.academic-loading-status {
    min-height: 18px;
    color: #aaa4bd;
    font-size: 12px;
    text-align: center;
}

.academic-loading-track {
    width: min(260px, 75%);
    height: 5px;
    overflow: hidden;
    border-radius: 99px;
    background: rgba(255,255,255,.12);
}

.academic-loading-track-fill {
    width: 0%;
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, #a87927, #f3d58b);
    transition: width .12s linear;
}
    </style>
</head>

<body>

<div class="app-shell">

    <div class="backdrop" id="backdrop"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-symbol" id="brandSymbol" aria-label="Logo SIMASHTER">SH</div>

            <div class="brand-copy">
                <div class="brand-name">SIMASHTER</div>
                <div class="brand-sub">PSHT CABANG SLEMAN</div>
            </div>

            <button class="brand-toggle" id="collapseButton" type="button"
                    aria-label="Lipat atau lebarkan sidebar"
                    title="Lipat / lebarkan sidebar (Ctrl+B)">
                <span class="brand-toggle-icon">☰</span>
            </button>
        </div>

        <div class="sidebar-scroll">

            <div class="section-label">Dashboard</div>

            <nav class="nav-group">
                <a href="#dashboard" class="nav-link active"
                   data-section="dashboard" data-tooltip="Dashboard">
                    <span class="nav-icon">▦</span>
                    <span class="menu-label">Dashboard</span>
                </a>
            </nav>

            <div class="section-label">Manajemen Data</div>

            <div class="nav-group">
                <button class="nav-parent" data-tooltip="Data Siswa"
                        aria-expanded="false">
                    <span class="nav-icon">♙</span>
                    <span class="menu-label">Data Siswa</span>
                    <span class="nav-badge">Data</span>
                    <span class="nav-arrow">⌄</span>
                </button>
                <div class="submenu">
                    <div class="submenu-inner">
                        <a href="#" class="placeholder-link">Seluruh Siswa</a>
                        <a href="#" class="placeholder-link">Pendaftaran Siswa</a>
                        <a href="#" class="placeholder-link">Verifikasi Pendaftaran</a>
                        <a href="#" class="placeholder-link">Riwayat Tingkatan</a>
                        <a href="#" class="placeholder-link">Riwayat Jurusan</a>
                    </div>
                </div>
            </div>

            <div class="nav-group">
                <button class="nav-parent" data-tooltip="Data Warga"
                        aria-expanded="false">
                    <span class="nav-icon">♧</span>
                    <span class="menu-label">Data Warga</span>
                    <span class="nav-arrow">⌄</span>
                </button>
                <div class="submenu">
                    <div class="submenu-inner">
                        <a href="#" class="placeholder-link">Seluruh Warga</a>
                        <a href="#" class="placeholder-link">Data Pengesahan</a>
                    </div>
                </div>
            </div>

            <div class="nav-group">
                <button class="nav-parent" data-tooltip="Wilayah Organisasi"
                        aria-expanded="false">
                    <span class="nav-icon">⌂</span>
                    <span class="menu-label">Wilayah Organisasi</span>
                    <span class="nav-arrow">⌄</span>
                </button>
                <div class="submenu">
    <div class="submenu-inner">
        <a href="#" class="placeholder-link">Data Ranting</a>
        <a href="#" class="placeholder-link">Data Komisariat</a>
        <a href="{{ route('dashboard.admin-cabang.rayons.index') }}">Data Rayon</a>
    </div>
</div>
            </div>

            <div class="section-label">Administrasi Cabang</div>

            <div class="nav-group">
                <button class="nav-parent" data-tooltip="Pengesahan"
                        aria-expanded="false">
                    <span class="nav-icon">✦</span>
                    <span class="menu-label">Pengesahan</span>
                    <span class="nav-arrow">⌄</span>
                </button>
                <div class="submenu">
                    <div class="submenu-inner">
                        <a href="#" class="placeholder-link">Calon Pengesahan</a>
                        <a href="#" class="placeholder-link">Data Pengesahan</a>
                        <a href="#" class="placeholder-link">Persetujuan</a>
                        <a href="#" class="placeholder-link">Cetak Sertifikat</a>
                    </div>
                </div>
            </div>

            <div class="nav-group">
                <button class="nav-parent" data-tooltip="Kegiatan & Agenda"
                        aria-expanded="false">
                    <span class="nav-icon">▣</span>
                    <span class="menu-label">Kegiatan & Agenda</span>
                    <span class="nav-arrow">⌄</span>
                </button>
                <div class="submenu">
                    <div class="submenu-inner">
                        <a href="#" class="placeholder-link">Agenda Cabang</a>
                        <a href="#" class="placeholder-link">Pengajuan Agenda</a>
                        <a href="#" class="placeholder-link">Kalender Kegiatan</a>
                    </div>
                </div>
            </div>

            <div class="nav-group">
                <button class="nav-parent" data-tooltip="Berita & Pengumuman"
                        aria-expanded="false">
                    <span class="nav-icon">▤</span>
                    <span class="menu-label">Berita & Pengumuman</span>
                    <span class="nav-arrow">⌄</span>
                </button>
                <div class="submenu">
                    <div class="submenu-inner">
                        <a href="#" class="placeholder-link">Daftar Berita</a>
                        <a href="#" class="placeholder-link">Buat Pengumuman</a>
                        <a href="#" class="placeholder-link">Publikasi</a>
                    </div>
                </div>
            </div>

            <div class="nav-group">
                <a href="#" class="nav-link placeholder-link"
                   data-tooltip="Laporan">
                    <span class="nav-icon">▥</span>
                    <span class="menu-label">Laporan & Statistik</span>
                </a>
            </div>

            <div class="section-label">Sistem</div>

            <div class="nav-group">
                <button class="nav-parent" data-tooltip="Pengaturan"
                        aria-expanded="false">
                    <span class="nav-icon">⚙</span>
                    <span class="menu-label">Pengaturan</span>
                    <span class="nav-arrow">⌄</span>
                </button>
                <div class="submenu">
                    <div class="submenu-inner">
                        <a href="#" class="placeholder-link">Manajemen Akun</a>
                        <a href="#" class="placeholder-link">Role & Permission</a>
                        
<a href="{{ route('dashboard.admin-cabang.academic-periods.index') }}"
   id="openAcademicPeriod">
    Periode Pendidikan
</a>

                        <a href="#" class="placeholder-link">Konfigurasi Website</a>
                        <a href="#" class="placeholder-link">Audit Log</a>
                    </div>
                </div>
            </div>

        </div>

        <div class="sidebar-bottom">
<div class="sidebar-footer-copy">
                SIMASHTER v1.0<br>
                © 2026 KOMINFO PSHT Cabang Sleman
            </div>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main" id="mainContent">

    @php
        $currentUser = auth()->user();

        $profilePhoto = $currentUser->photo_path
            ? \Illuminate\Support\Facades\Storage::url($currentUser->photo_path)
            : null;

        $roleLabel = $currentUser->role->display_name
            ?? $currentUser->role->name
            ?? 'Pengguna SIMASHTER';
    @endphp

    <header class="topbar">

            <div class="topbar-left">
<button class="icon-button mobile-menu-button hamburger"
                        id="mobileMenuButton"
                        type="button"
                        aria-label="Buka menu"
                        aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>

                <div>
                    <h1 class="page-title">Dashboard Admin Cabang</h1>
                    <p class="page-subtitle">
                        Pusat Kendali Administrasi PSHT Cabang Sleman
                    </p>
                </div>

            </div>

            <div class="topbar-actions">

                <button class="icon-button theme-button"
                        id="themeButton"
                        type="button"
                        title="Ganti mode tampilan">
                    <span class="theme-dot"></span>
                    <span id="themeIcon">◐</span>
                    <span class="theme-text" id="themeText">Gelap</span>
                    <span>⌄</span>
                </button>

                <div class="user-profile">
                    <button class="user-profile-button" id="userProfileButton"
                            type="button" aria-expanded="false"
                            aria-haspopup="true" aria-controls="profileDropdown">
                        <span class="topbar-avatar">
                            @if($profilePhoto)
                                <img src="{{ $profilePhoto }}" alt="Foto profil {{ $currentUser->display_name ?? $currentUser->name }}">
                            @else
                                <span class="avatar-fallback">SH</span>
                            @endif
                        </span>
                        <span class="user-profile-copy">
                            <strong>{{ $currentUser->display_name ?? $currentUser->name }}</strong>
                            <small>{{ $roleLabel }}</small>
                        </span>
                        <span class="profile-chevron">⌄</span>
                    </button>

                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="profile-dropdown-heading">
                            <strong>{{ $currentUser->display_name ?? $currentUser->name }}</strong>
                            <span>{{ $currentUser->username }}</span>
                        </div>
                        <div class="profile-dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="profile-logout">
                                <span>↪</span> Keluar dari SIMASHTER
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </header>

        <!-- HERO + PERSIAPAN PENGESAHAN -->
        <section class="welcome animate-in" id="dashboard">
            <div class="welcome-layout">
                <div class="welcome-content">
                    <div class="welcome-kicker">
                        ✦ Sistem Informasi Manajemen SH Terate
                    </div>

                    <h1>Sugeng Rawuh, Admin Cabang!</h1>

                    <p>
                        Selamat datang di pusat kendali SIMASHTER.
                        Pantau, kelola, dan koordinasikan administrasi,
                        pendataan siswa, serta perkembangan organisasi
                        PSHT Cabang Sleman secara terintegrasi.
                    </p>
                </div>

                <article class="welcome-prep">
                    <div class="welcome-prep-top">
                        <span class="welcome-prep-label">Persiapan Pengesahan 2027</span>
                        <span>✦</span>
                    </div>
                    <div class="welcome-prep-value">
                        <span class="count-up" data-count="{{ $totalCalonPengesahan }}">{{ number_format($totalCalonPengesahan, 0, ',', '.') }}</span>
                    </div>
                    <div class="welcome-prep-note">
                        Calon siswa yang memiliki catatan target pengesahan 2027
                    </div>
                </article>
            </div>
        </section>

        <!-- WILAYAH -->
        <div class="section-heading" id="wilayah">
            <h3>Rekapitulasi Data Wilayah</h3>
            <span>Data langsung dari database</span>
        </div>

        <section class="stats-grid">

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-caption">Total Siswa Aktif</span>
                    <span class="stat-icon">♙</span>
                </div>
                <div class="stat-value">
                    <span class="count-up" data-count="{{ $totalSiswaAktif }}">{{ number_format($totalSiswaAktif, 0, ',', '.') }}</span>
                </div>
                <div class="stat-foot">Seluruh wilayah Cabang Sleman</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-caption">Ranting Aktif</span>
                    <span class="stat-icon">⌂</span>
                </div>
                <div class="stat-value">
                    <span class="count-up" data-count="{{ $totalRanting }}">{{ number_format($totalRanting, 0, ',', '.') }}</span>
                </div>
                <div class="stat-foot">Tingkat kecamatan</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-caption">Komisariat Aktif</span>
                    <span class="stat-icon">▦</span>
                </div>
                <div class="stat-value">
                    <span class="count-up" data-count="{{ $totalKomisariat }}">{{ number_format($totalKomisariat, 0, ',', '.') }}</span>
                </div>
                <div class="stat-foot">Wilayah komisariat terdaftar</div>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span class="stat-caption">Rayon Aktif</span>
                    <span class="stat-icon">♧</span>
                </div>
                <div class="stat-value">
                    <span class="count-up" data-count="{{ $totalRayon }}">{{ number_format($totalRayon, 0, ',', '.') }}</span>
                </div>
                <div class="stat-foot">Tempat latihan terdaftar</div>
            </article>

        </section>

        <!-- TINGKATAN -->
        <div class="section-heading" id="tingkatan">
            <h3>Rekapitulasi Tingkatan Siswa</h3>
            <span>Polos sampai Putih</span>
        </div>

        <section class="levels-grid">

            @foreach($rekapTingkatan as $level)
                <article class="level-card">
                    <div class="level-top">
                        <span class="level-color"></span>
                        <span class="level-name">{{ $level->level_name }}</span>
                    </div>

                    <div class="level-number">
                        <span class="count-up" data-count="{{ $level->total_siswa_aktif }}">{{ number_format($level->total_siswa_aktif, 0, ',', '.') }}</span>
                    </div>

                    <div class="level-note">Siswa aktif</div>

                    @php
                        $persentaseLevel = $totalSiswaAktif > 0
                            ? round(($level->total_siswa_aktif / $totalSiswaAktif) * 100, 1)
                            : 0;
                    @endphp

                    <div class="level-progress-meta">
                        <span>Proporsi siswa</span>
                        <strong>{{ number_format($persentaseLevel, 1, ',', '.') }}%</strong>
                    </div>
                    <div class="progress-track"
                         role="progressbar"
                         aria-label="Proporsi siswa tingkat {{ $level->level_name }}"
                         aria-valuemin="0"
                         aria-valuemax="100"
                         aria-valuenow="{{ $persentaseLevel }}">
                        <span class="progress-fill"
                              data-progress="{{ $persentaseLevel }}"
                              style="width: 0%"></span>
                    </div>
                </article>
            @endforeach

        </section>

        <!-- GRAFIK DAN INFORMASI -->
        <div class="section-heading" id="informasi">
            <h3>Grafik & Informasi Cabang</h3>
            <span>Pusat informasi organisasi</span>
        </div>

        <section class="feature-grid">

            <article class="panel">
                <div class="panel-header">
                    <h3>Grafik Perkembangan Anggota</h3>
                    <span class="panel-tag">Tahunan</span>
                </div>

                <div class="chart-summary">
                    <div>
                        <strong>Distribusi siswa berdasarkan tingkatan</strong>
                        <span>Rekap data siswa aktif saat ini</span>
                    </div>
                    <span class="chart-total">{{ number_format($totalSiswaAktif, 0, ',', '.') }} siswa</span>
                </div>
                <div class="chart-canvas-wrap">
                    <canvas id="levelDistributionChart"
                            role="img"
                            aria-label="Grafik jumlah siswa aktif berdasarkan tingkatan"></canvas>
                </div>
            </article>

            <article class="panel">
                <div class="panel-header">
                    <h3>Jadwal / Kegiatan / Event Cabang</h3>
                    <span class="panel-tag">Agenda</span>
                </div>

                <div class="empty-state">
                    <span class="placeholder-icon">▣</span>
                    Agenda kegiatan Cabang akan ditampilkan
                    setelah data kegiatan diterbitkan.
                </div>
            </article>

            <article class="panel">
                <div class="panel-header">
                    <h3>Berita & Pengumuman</h3>
                    <span class="panel-tag">Informasi resmi</span>
                </div>

                <div class="empty-state">
                    <span class="placeholder-icon">▤</span>
                    Pengumuman resmi, agenda latihan bersama,
                    dan informasi organisasi akan ditampilkan di sini.
                </div>
            </article>

            <article class="panel">
                <div class="panel-header">
                    <h3>Informasi Sistem</h3>
                    <span class="panel-tag">SIMASHTER</span>
                </div>

                <div class="announcement">
                    <div class="announcement-icon">✦</div>
                    <div>
                        <strong>SIMASHTER</strong>
                        <p>
                            Sistem Informasi Manajemen SH Terate
                            PSHT Cabang Sleman.
                        </p>
                    </div>
                </div>

                <div class="announcement">
                    <div class="announcement-icon">⌂</div>
                    <div>
                        <strong>Pengelola Platform</strong>
                        <p>
                            Tim KOMINFO PSHT Cabang Sleman 2026.
                        </p>
                    </div>
                </div>
            </article>

        </section>

        <footer class="footer">
            © Copyright SIMASHTER — Tim KOMINFO PSHT Cabang Sleman 2026
        </footer>

    </main>

</div>

<!-- POPUP MODAL PERIODE PENDIDIKAN -->

<div class="academic-modal-overlay" id="academicModal" role="dialog" aria-modal="true" aria-labelledby="academicModalTitle">

    
<div class="academic-modal">

    <span id="academicModalTitle" class="sr-only">Manajemen Periode Akademik</span>

    <div class="academic-loading" id="academicLoading" aria-live="polite">
        <div class="academic-loading-ring" id="academicLoadingRing">
            <span class="academic-loading-percent" id="academicLoadingPercent">0%</span>
        </div>

        <div class="academic-loading-title">Menyiapkan Periode Pendidikan</div>
        <div class="academic-loading-status" id="academicLoadingStatus">
            Menghubungkan ke halaman...
        </div>

        <div class="academic-loading-track">
            <div class="academic-loading-track-fill" id="academicLoadingTrackFill"></div>
        </div>
    </div>

    <button
        type="button"
        class="academic-modal-close"
        id="closeAcademicModal"
        aria-label="Tutup Periode Pendidikan">
        ×
    </button>

    <iframe
        id="academicModalFrame"
        title="Manajemen Periode Akademik">
    </iframe>

</div>


</div>

<!-- AKHIR POPUP MODAL -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
    // ==========================================
    // 1. SIDEBAR COLLAPSE DESKTOP
    // ==========================================

    const body = document.body;
    const collapseButton = document.getElementById('collapseButton');
    const brandSymbol = document.getElementById('brandSymbol');

    function toggleDesktopSidebar() {
        if (window.innerWidth > 850) {
            body.classList.toggle('sidebar-collapsed');
        }
    }

    collapseButton?.addEventListener('click', toggleDesktopSidebar);
    brandSymbol?.addEventListener('click', () => {
        if (body.classList.contains('sidebar-collapsed')) {
            toggleDesktopSidebar();
        }
    });

    // Keyboard shortcut: Ctrl + B
    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) &&
            event.key.toLowerCase() === 'b') {
            event.preventDefault();

            if (window.innerWidth > 850) {
                body.classList.toggle('sidebar-collapsed');
            }
        }
    });

    // ==========================================
    // 2. MOBILE DRAWER
    // ==========================================

    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const backdrop = document.getElementById('backdrop');

    function openMobileSidebar() {
        body.classList.add('mobile-sidebar-open');
        backdrop.classList.add('show');
        mobileMenuButton.classList.add('is-open');
        mobileMenuButton.setAttribute('aria-expanded', 'true');
    }

    function closeMobileSidebar() {
        body.classList.remove('mobile-sidebar-open');
        backdrop.classList.remove('show');
        mobileMenuButton.classList.remove('is-open');
        mobileMenuButton.setAttribute('aria-expanded', 'false');
    }

    mobileMenuButton.addEventListener('click', () => {
        if (body.classList.contains('mobile-sidebar-open')) {
            closeMobileSidebar();
        } else {
            openMobileSidebar();
        }
    });

    backdrop.addEventListener('click', closeMobileSidebar);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMobileSidebar();
        }
    });

    // ==========================================
    // 3. ACCORDION MENU
    // ==========================================

    document.querySelectorAll('.nav-parent').forEach((button) => {
        button.addEventListener('click', () => {
            if (body.classList.contains('sidebar-collapsed') &&
                window.innerWidth > 850) {
                body.classList.remove('sidebar-collapsed');
            }

            const group = button.closest('.nav-group');
            const isOpen = group.classList.contains('open');

            group.classList.toggle('open', !isOpen);
            button.setAttribute('aria-expanded', String(!isOpen));
        });
    });

    // ==========================================
    // 4. ACTIVE MENU & SCROLLSPY
    // ==========================================

    const sectionLinks = document.querySelectorAll('[data-section]');
    const sections = document.querySelectorAll(
        '#dashboard, #wilayah, #tingkatan, #pengesahan, #informasi'
    );

    function setActiveSection(sectionId) {
        sectionLinks.forEach((link) => {
            link.classList.toggle(
                'active',
                link.dataset.section === sectionId
            );
        });
    }

    const observer = new IntersectionObserver((entries) => {
        const visible = entries
            .filter(entry => entry.isIntersecting)
            .sort((a, b) =>
                b.intersectionRatio - a.intersectionRatio
            );

        if (visible.length) {
            setActiveSection(visible[0].target.id);
        }
    }, {
        rootMargin: '-15% 0px -65% 0px',
        threshold: [0, .2, .5, .8]
    });

    sections.forEach(section => observer.observe(section));

    // ==========================================
    // 5. PLACEHOLDER MENU
    // ==========================================

    document.querySelectorAll('.placeholder-link').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            alert(
                'Menu ini sudah disiapkan pada struktur navigasi. ' +
                'Halaman dan fungsi backend akan dibangun pada tahap berikutnya.'
            );
        });
    });

    // ==========================================
    // 6. THEME: LIGHT / DARK / FULL COLOR
    // ==========================================

    const themeButton = document.getElementById('themeButton');
    const themeText = document.getElementById('themeText');
    const themeIcon = document.getElementById('themeIcon');

    const themes = [
        { name: 'light', label: 'Terang', icon: '☀' },
        { name: 'dark', label: 'Gelap', icon: '◐' },
        { name: 'color', label: 'Full Color', icon: '✿' }
    ];

    function applyTheme(themeName) {
        const theme = themes.find(item => item.name === themeName)
            || themes[1];

        document.documentElement.dataset.theme = theme.name;
        themeText.textContent = theme.label;
        themeIcon.textContent = theme.icon;

        localStorage.setItem('simashter-theme', theme.name);
    }

    const savedTheme = localStorage.getItem('simashter-theme') || 'dark';
    applyTheme(savedTheme);

    themeButton.addEventListener('click', () => {
        const current = document.documentElement.dataset.theme;
        const currentIndex = themes.findIndex(
            item => item.name === current
        );

        const next = themes[(currentIndex + 1) % themes.length];
        applyTheme(next.name);
    });

    // ==========================================
    // 7. SWIPE GESTURE MOBILE
    // ==========================================

    let touchStartX = 0;
    let touchStartY = 0;

    document.addEventListener('touchstart', (event) => {
        touchStartX = event.changedTouches[0].screenX;
        touchStartY = event.changedTouches[0].screenY;
    }, { passive: true });

    document.addEventListener('touchend', (event) => {
        if (window.innerWidth > 850) return;

        const touchEndX = event.changedTouches[0].screenX;
        const touchEndY = event.changedTouches[0].screenY;

        const deltaX = touchEndX - touchStartX;
        const deltaY = touchEndY - touchStartY;

        if (Math.abs(deltaX) < 65 ||
            Math.abs(deltaX) < Math.abs(deltaY)) {
            return;
        }

        if (touchStartX < 35 && deltaX > 0) {
            openMobileSidebar();
        }

        if (body.classList.contains('mobile-sidebar-open') &&
            deltaX < 0) {
            closeMobileSidebar();
        }
    }, { passive: true });

    // ==========================================
    // 8. RESPONSIVE CLEANUP
    // ==========================================

    window.addEventListener('resize', () => {
        if (window.innerWidth > 850) {
            closeMobileSidebar();
        }
    });
    // JAVASCRIPT LAMA TETAP DIPERTAHANKAN

// USER PROFILE DROPDOWN
const userProfileButton = document.getElementById('userProfileButton');
const profileDropdown = document.getElementById('profileDropdown');

userProfileButton?.addEventListener('click', (event) => {
    event.stopPropagation();

    const isOpen = profileDropdown.classList.toggle('show');

    userProfileButton.setAttribute(
        'aria-expanded',
        String(isOpen)
    );
});

document.addEventListener('click', (event) => {
    if (!event.target.closest('.user-profile')) {
        profileDropdown?.classList.remove('show');
        userProfileButton?.setAttribute('aria-expanded', 'false');
    }
});


    // ==========================================
    // GRAFIK TINGKATAN + ANIMASI PROGRESS BAR
    // Data grafik berasal dari agregasi database yang dikirim controller.
    // ==========================================
    const levelLabels = @json($rekapTingkatan->pluck('level_name')->values());
    const levelValues = @json($rekapTingkatan->pluck('total_siswa_aktif')->values());
    const chartCanvas = document.getElementById('levelDistributionChart');

    if (chartCanvas && window.Chart) {
        const chartContext = chartCanvas.getContext('2d');

        new Chart(chartContext, {
            type: 'bar',
            data: {
                labels: levelLabels,
                datasets: [{
                    label: 'Siswa aktif',
                    data: levelValues,
                    backgroundColor: [
                        'rgba(220, 220, 220, 0.82)',
                        'rgba(230, 163, 173, 0.86)',
                        'rgba(33, 132, 75, 0.86)',
                        'rgba(245, 245, 245, 0.88)'
                    ],
                    borderColor: [
                        '#c8c8c8', '#d58d9a', '#21844b', '#d8d8d8'
                    ],
                    borderWidth: 1,
                    borderRadius: 7,
                    borderSkipped: false,
                    maxBarThickness: 48
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1400,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        displayColors: false,
                        callbacks: {
                            label: (context) =>
                                `${new Intl.NumberFormat('id-ID').format(context.raw)} siswa aktif`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: getComputedStyle(document.documentElement).getPropertyValue('--muted').trim() }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: getComputedStyle(document.documentElement).getPropertyValue('--muted').trim()
                        },
                        grid: {
                            color: getComputedStyle(document.documentElement).getPropertyValue('--border').trim()
                        }
                    }
                }
            }
        });
    }

    // Progress bar bergerak dari 0% menuju proporsi aktual tiap tingkatan.
    const progressBars = document.querySelectorAll('.progress-fill[data-progress]');
    if ('IntersectionObserver' in window) {
        const progressObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const bar = entry.target;
                const value = Math.max(0, Math.min(100, Number(bar.dataset.progress || 0)));
                requestAnimationFrame(() => {
                    bar.style.width = `${value}%`;
                });
                observer.unobserve(bar);
            });
        }, { threshold: 0.25 });

        progressBars.forEach((bar) => progressObserver.observe(bar));
    } else {
        progressBars.forEach((bar) => {
            bar.style.width = `${Math.max(0, Math.min(100, Number(bar.dataset.progress || 0)))}%`;
        });
    }

    // COUNT-UP ANIMATION: angka bergerak dari 0 ke nilai database.
    document.querySelectorAll('[data-count]').forEach((element) => {
        const target = Number(element.dataset.count || 0);
        const duration = 1100;
        const startTime = performance.now();

        function animateCount(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(target * eased);
            element.textContent = new Intl.NumberFormat('id-ID').format(current);

            if (progress < 1) requestAnimationFrame(animateCount);
        }

        element.textContent = new Intl.NumberFormat('id-ID').format(0);
        requestAnimationFrame(animateCount);
    });

/* ==========================================
   9. MODAL PERIODE PENDIDIKAN + LOADING 1-100%
========================================== */

const academicTrigger = document.getElementById('openAcademicPeriod');
const academicModal = document.getElementById('academicModal');
const academicFrame = document.getElementById('academicModalFrame');
const academicLoading = document.getElementById('academicLoading');
const academicLoadingRing = document.getElementById('academicLoadingRing');
const academicLoadingPercent = document.getElementById('academicLoadingPercent');
const academicLoadingStatus = document.getElementById('academicLoadingStatus');
const academicLoadingTrackFill = document.getElementById('academicLoadingTrackFill');
const closeAcademicButton = document.getElementById('closeAcademicModal');

let academicLoadingAnimation = null;
let academicLoadingProgress = 0;

function updateAcademicLoading(value) {
    academicLoadingProgress = Math.max(0, Math.min(100, Math.round(value)));

    if (academicLoadingPercent) {
        academicLoadingPercent.textContent = academicLoadingProgress + '%';
    }

    if (academicLoadingRing) {
        academicLoadingRing.style.setProperty(
            '--progress',
            (academicLoadingProgress * 3.6) + 'deg'
        );
    }

    if (academicLoadingTrackFill) {
        academicLoadingTrackFill.style.width = academicLoadingProgress + '%';
    }

    if (academicLoadingStatus) {
        if (academicLoadingProgress < 30) {
            academicLoadingStatus.textContent = 'Menghubungkan ke halaman...';
        } else if (academicLoadingProgress < 60) {
            academicLoadingStatus.textContent = 'Memuat informasi periode...';
        } else if (academicLoadingProgress < 90) {
            academicLoadingStatus.textContent = 'Menyiapkan tampilan akademik...';
        } else if (academicLoadingProgress < 100) {
            academicLoadingStatus.textContent = 'Menyelesaikan proses pemuatan...';
        } else {
            academicLoadingStatus.textContent = 'Halaman berhasil dimuat.';
        }
    }
}

function startAcademicLoading() {
    if (academicLoadingAnimation) {
        cancelAnimationFrame(academicLoadingAnimation);
        academicLoadingAnimation = null;
    }

    updateAcademicLoading(0);

    const startedAt = performance.now();
    const minimumDuration = 900;

    function animate(now) {
        const elapsed = now - startedAt;

        // Progress animasi hanya sampai 90% selama iframe masih memuat.
        // 100% hanya ditampilkan setelah event load iframe benar-benar terjadi.
        const simulatedProgress = Math.min(90, (elapsed / minimumDuration) * 90);
        updateAcademicLoading(simulatedProgress);

        if (academicLoadingProgress < 90) {
            academicLoadingAnimation = requestAnimationFrame(animate);
        } else {
            academicLoadingAnimation = null;
        }
    }

    academicLoadingAnimation = requestAnimationFrame(animate);
}

function finishAcademicLoading() {
    if (academicLoadingAnimation) {
        cancelAnimationFrame(academicLoadingAnimation);
        academicLoadingAnimation = null;
    }

    updateAcademicLoading(100);

    // Beri waktu singkat agar angka 100% sempat terlihat sebelum overlay hilang.
    window.setTimeout(function() {
        academicLoading?.classList.add('hidden');
    }, 250);
}

function openAcademicModal(event) {
    event.preventDefault();

    if (!academicModal || !academicFrame || !academicLoading || !academicTrigger) {
        return;
    }

    academicLoading.classList.remove('hidden');
    academicModal.classList.add('active');
    document.body.classList.add('academic-modal-open');

    startAcademicLoading();

    // Pasang handler sebelum mengganti src agar event load tidak terlewat.
    academicFrame.onload = finishAcademicLoading;
    academicFrame.src = academicTrigger.href;
}

function closeAcademicModal() {
    if (!academicModal || !academicFrame || !academicLoading) {
        return;
    }

    academicModal.classList.remove('active');
    document.body.classList.remove('academic-modal-open');

    if (academicLoadingAnimation) {
        cancelAnimationFrame(academicLoadingAnimation);
        academicLoadingAnimation = null;
    }

    academicFrame.onload = null;
    academicFrame.src = 'about:blank';
    academicLoading.classList.remove('hidden');
    updateAcademicLoading(0);
}

closeAcademicButton?.addEventListener('click', closeAcademicModal);
academicTrigger?.addEventListener('click', openAcademicModal);


// Tekan ESC untuk menutup popup.
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && academicModal?.classList.contains('active')) {
        closeAcademicModal();
    }
});

</script>

</body>
</html>