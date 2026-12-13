<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konfigurasi Website | SIMASHTER</title>

    <style>
        :root {
            --cw-bg: #191b22;
            --cw-panel: #22252e;
            --cw-panel-2: #2b2f39;
            --cw-text: #f5f5f7;
            --cw-muted: #a4a8b4;
            --cw-border: rgba(255,255,255,.09);
            --cw-red: #c62832;
            --cw-red-dark: #851d28;
            --cw-gold: #f2bd4b;
            --cw-green: #36b878;
            --cw-shadow: 0 15px 40px rgba(0,0,0,.18);
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: var(--cw-bg);
            color: var(--cw-text);
            font-family: Arial, Helvetica, sans-serif;
        }

        button, input, select {
            font: inherit;
        }

        .cw-root {
            width: 100%;
            height: 100%;
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* HEADER */

        .cw-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--cw-border);
            flex: 0 0 auto;
        }

        .cw-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .cw-brand-icon {
            width: 47px;
            height: 47px;
            flex: 0 0 47px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: linear-gradient(145deg, #dc3d46, #791923);
            color: white;
            font-size: 19px;
            font-weight: 900;
            box-shadow: 0 7px 20px rgba(190,30,40,.22);
        }

        .cw-title {
            margin: 0;
            font-size: clamp(17px, 2vw, 23px);
            font-weight: 900;
        }

        .cw-subtitle {
            margin-top: 5px;
            color: var(--cw-muted);
            font-size: 11px;
        }

        .cw-close {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            border: 0;
            border-radius: 10px;
            background: var(--cw-red);
            color: white;
            font-size: 25px;
            cursor: pointer;
            transition: .2s ease;
        }

        .cw-close:hover {
            background: #ed3540;
            transform: rotate(90deg);
        }

        /* INTRO */

        .cw-intro {
            margin: 17px 0;
            padding: 15px 18px;
            display: flex;
            align-items: center;
            gap: 13px;
            border: 1px solid rgba(242,189,75,.2);
            border-radius: 13px;
            background: linear-gradient(110deg, rgba(198,40,50,.16), rgba(242,189,75,.05));
            flex: 0 0 auto;
        }

        .cw-intro-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: rgba(242,189,75,.14);
            color: var(--cw-gold);
            font-size: 19px;
        }

        .cw-intro strong {
            display: block;
            font-size: 13px;
        }

        .cw-intro p {
            margin: 4px 0 0;
            color: var(--cw-muted);
            font-size: 11px;
            line-height: 1.5;
        }

        /* MAIN LAYOUT */

        .cw-layout {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 17px;
            flex: 1 1 auto;
            min-height: 0;
        }

        /* NAVIGATION */

        .cw-nav {
            padding: 12px;
            border: 1px solid var(--cw-border);
            border-radius: 14px;
            background: var(--cw-panel);
            overflow-y: auto;
        }

        .cw-nav-label {
            margin: 5px 9px 12px;
            color: var(--cw-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .cw-tab {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 11px;
            margin-bottom: 5px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: transparent;
            color: var(--cw-muted);
            text-align: left;
            font-size: 12px;
            cursor: pointer;
            transition: .2s ease;
        }

        .cw-tab:hover {
            background: var(--cw-panel-2);
            color: white;
        }

        .cw-tab.active {
            color: white;
            background: linear-gradient(100deg, rgba(198,40,50,.35), rgba(133,29,40,.16));
            border-color: rgba(220,60,70,.25);
        }

        .cw-tab-icon {
            width: 23px;
            text-align: center;
            font-size: 16px;
        }

        .cw-tab.active .cw-tab-icon {
            color: var(--cw-gold);
        }

        .cw-tab-label {
            flex: 1;
        }

        .cw-tab-status {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--cw-green);
        }

        /* CONTENT */

        .cw-content {
            min-width: 0;
            overflow-y: auto;
            padding: 22px;
            border: 1px solid var(--cw-border);
            border-radius: 14px;
            background: var(--cw-panel);
            scrollbar-width: thin;
            scrollbar-color: #454a58 transparent;
        }

        .cw-section {
            display: none;
            animation: cwFade .25s ease;
        }

        .cw-section.active {
            display: block;
        }

        @keyframes cwFade {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .cw-section-heading {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--cw-border);
        }

        .cw-section-heading h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 900;
        }

        .cw-section-heading p {
            margin: 6px 0 0;
            color: var(--cw-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* FORM */

        .cw-form {
            max-width: 850px;
        }

        .cw-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .cw-field {
            min-width: 0;
        }

        .cw-field.full {
            grid-column: 1 / -1;
        }

        .cw-field label {
            display: block;
            margin-bottom: 8px;
            color: #e8e9ed;
            font-size: 11px;
            font-weight: 800;
        }

        .cw-required {
            color: #ff777e;
        }

        .cw-input,
        .cw-select {
            width: 100%;
            height: 43px;
            padding: 0 13px;
            border: 1px solid #494e5a;
            border-radius: 9px;
            outline: none;
            background: #30343e;
            color: white;
            font-size: 12px;
            transition: .2s ease;
        }

        .cw-input:focus,
        .cw-select:focus {
            border-color: var(--cw-gold);
            box-shadow: 0 0 0 3px rgba(242,189,75,.1);
        }

        .cw-input::placeholder {
            color: #858b99;
        }

        .cw-select option {
            background: #30343e;
            color: white;
        }

        .cw-hint {
            margin-top: 6px;
            color: var(--cw-muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .cw-color-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cw-color {
            width: 54px;
            height: 43px;
            padding: 3px;
            border: 1px solid #494e5a;
            border-radius: 9px;
            background: #30343e;
            cursor: pointer;
        }

        .cw-color-value {
            color: var(--cw-muted);
            font-size: 11px;
        }

        /* BUTTONS */

        .cw-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
            padding-top: 17px;
            border-top: 1px solid var(--cw-border);
        }

        .cw-button {
            min-height: 39px;
            padding: 0 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .cw-button-primary {
            background: var(--cw-red);
            color: white;
        }

        .cw-button-primary:hover {
            background: #e43a45;
            transform: translateY(-1px);
        }

        .cw-button:disabled {
            opacity: .6;
            cursor: wait;
            transform: none;
        }

        /* FEEDBACK */

        .cw-feedback {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 11px;
            line-height: 1.6;
        }

        .cw-feedback.success {
            color: #b8f5d1;
            border: 1px solid rgba(54,184,120,.3);
            background: rgba(54,184,120,.12);
        }

        .cw-feedback.error {
            color: #ffc2c7;
            border: 1px solid rgba(220,60,70,.3);
            background: rgba(220,60,70,.12);
        }

        .cw-feedback ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        /* INFORMATIONAL PANELS */

        .cw-info-card {
            padding: 20px;
            border: 1px solid var(--cw-border);
            border-radius: 12px;
            background: var(--cw-panel-2);
        }

        .cw-info-icon {
            font-size: 25px;
            color: var(--cw-gold);
        }

        .cw-info-card h3 {
            margin: 10px 0 7px;
            font-size: 14px;
        }

        .cw-info-card p {
            margin: 0;
            color: var(--cw-muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .cw-status-label {
            display: inline-block;
            margin-top: 15px;
            padding: 5px 10px;
            border-radius: 20px;
            background: rgba(242,189,75,.12);
            color: var(--cw-gold);
            font-size: 9px;
            font-weight: 800;
        }

        .cw-footer {
            flex: 0 0 auto;
            padding-top: 12px;
            color: #777e8d;
            text-align: right;
            font-size: 9px;
        }

        @media(max-width:760px) {
            .cw-root {
                padding: 12px;
            }

            .cw-layout {
                grid-template-columns: 1fr;
                grid-template-rows: auto minmax(0, 1fr);
                gap: 10px;
            }

            .cw-nav {
                display: flex;
                gap: 5px;
                overflow-x: auto;
                padding: 8px;
            }

            .cw-nav-label {
                display: none;
            }

            .cw-tab {
                width: auto;
                flex: 0 0 auto;
                margin: 0;
                padding: 10px;
            }

            .cw-tab-label {
                white-space: nowrap;
            }

            .cw-content {
                padding: 15px;
            }

            .cw-form-grid {
                grid-template-columns: 1fr;
            }

            .cw-field.full {
                grid-column: auto;
            }

            .cw-intro {
                margin: 12px 0;
            }
        }

        @media(max-height:650px) {
            .cw-root {
                padding: 10px 14px;
            }

            .cw-intro {
                margin: 9px 0;
                padding: 9px 13px;
            }

            .cw-content {
                padding: 15px;
            }

            .cw-section-heading {
                margin-bottom: 13px;
                padding-bottom: 10px;
            }

            .cw-form-grid {
                gap: 11px;
            }

            .cw-form-footer {
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>

<div class="cw-root" id="websiteConfiguration">

    <!-- HEADER -->
    <header class="cw-header">
        <div class="cw-brand">
            <div class="cw-brand-icon">SH</div>
            <div>
                <h1 class="cw-title">Konfigurasi Website</h1>
                <div class="cw-subtitle">
                    SIMASHTER · Sistem Informasi Manajemen SH Terate
                </div>
            </div>
        </div>

        <button type="button"
                class="cw-close"
                id="closeWebsiteWorkspace"
                aria-label="Tutup konfigurasi"
                title="Kembali ke Dashboard">
            ×
        </button>
    </header>

    <!-- INTRO -->
    <div class="cw-intro">
        <div class="cw-intro-icon">⚙</div>
        <div>
            <strong>Pengaturan Sistem SIMASHTER</strong>
            <p>
                Kelola identitas, preferensi tampilan, dan pengaturan regional
                website PSHT Cabang Sleman.
            </p>
        </div>
    </div>

    <!-- MAIN -->
    <div class="cw-layout">

        <!-- SIDEBAR TAB -->
        <aside class="cw-nav">
            <div class="cw-nav-label">Konfigurasi</div>

            <button type="button" class="cw-tab active" data-tab="identity">
                <span class="cw-tab-icon">▣</span>
                <span class="cw-tab-label">Identitas Website</span>
                <span class="cw-tab-status"></span>
            </button>

            <button type="button" class="cw-tab" data-tab="appearance">
                <span class="cw-tab-icon">◐</span>
                <span class="cw-tab-label">Tampilan</span>
            </button>

            <button type="button" class="cw-tab" data-tab="regional">
                <span class="cw-tab-icon">◎</span>
                <span class="cw-tab-label">Regional</span>
            </button>

            <button type="button" class="cw-tab" data-tab="security">
                <span class="cw-tab-icon">♙</span>
                <span class="cw-tab-label">Keamanan</span>
            </button>

            <button type="button" class="cw-tab" data-tab="maintenance">
                <span class="cw-tab-icon">⚒</span>
                <span class="cw-tab-label">Maintenance</span>
            </button>
        </aside>

        <!-- CONTENT -->
        <main class="cw-content">

            @if(session('success'))
                <div class="cw-feedback success" role="status">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="cw-feedback error" role="alert">
                    <strong>Pengaturan belum berhasil disimpan.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TAB IDENTITAS -->
            <section class="cw-section active" id="tab-identity">

                <div class="cw-section-heading">
                    <h2>Identitas Website</h2>
                    <p>
                        Atur nama dan informasi utama yang digunakan
                        sebagai identitas platform SIMASHTER.
                    </p>
                </div>

                <form class="cw-form"
                      method="POST"
                      action="{{ route('dashboard.admin-cabang.website-settings.identity.update') }}">

                    @csrf
                    @method('PUT')

                    <div class="cw-form-grid">

                        <div class="cw-field">
                            <label for="site_name">
                                Nama Website <span class="cw-required">*</span>
                            </label>
                            <input class="cw-input"
                                   type="text"
                                   id="site_name"
                                   name="site_name"
                                   maxlength="100"
                                   required
                                   value="{{ old('site_name', $identity['site_name']) }}"
                                   placeholder="SIMASHTER">
                        </div>

                        <div class="cw-field">
                            <label for="organization_name">
                                Nama Organisasi <span class="cw-required">*</span>
                            </label>
                            <input class="cw-input"
                                   type="text"
                                   id="organization_name"
                                   name="organization_name"
                                   maxlength="150"
                                   required
                                   value="{{ old('organization_name', $identity['organization_name']) }}"
                                   placeholder="PSHT Cabang Sleman">
                        </div>

                        <div class="cw-field full">
                            <label for="site_description">
                                Deskripsi Website
                            </label>
                            <input class="cw-input"
                                   type="text"
                                   id="site_description"
                                   name="site_description"
                                   maxlength="255"
                                   value="{{ old('site_description', $identity['site_description']) }}"
                                   placeholder="Sistem Informasi Manajemen SH Terate">
                            <div class="cw-hint">
                                Deskripsi singkat platform SIMASHTER.
                            </div>
                        </div>

                        <div class="cw-field full">
                            <label for="copyright_text">
                                Teks Copyright
                            </label>
                            <input class="cw-input"
                                   type="text"
                                   id="copyright_text"
                                   name="copyright_text"
                                   maxlength="180"
                                   value="{{ old('copyright_text', $identity['copyright_text']) }}"
                                   placeholder="SIMASHTER">
                        </div>

                    </div>

                    <div class="cw-form-footer">
                        <button type="submit" class="cw-button cw-button-primary">
                            Simpan Identitas
                        </button>
                    </div>

                </form>
            </section>

            <!-- TAB TAMPILAN -->
            <section class="cw-section" id="tab-appearance">

                <div class="cw-section-heading">
                    <h2>Preferensi Tampilan</h2>
                    <p>
                        Simpan preferensi tema dan warna utama website.
                        Penerapan global ke seluruh halaman akan diintegrasikan
                        pada tahap berikutnya.
                    </p>
                </div>

                <form class="cw-form"
                      method="POST"
                      action="{{ route('dashboard.admin-cabang.website-settings.appearance.update') }}">

                    @csrf
                    @method('PUT')

                    <div class="cw-form-grid">

                        <div class="cw-field">
                            <label for="theme">
                                Tema Website <span class="cw-required">*</span>
                            </label>

                            <select class="cw-select" id="theme" name="theme" required>
                                <option value="light"
                                    @selected(old('theme', $appearance['theme']) === 'light')>
                                    Light Mode
                                </option>

                                <option value="dark"
                                    @selected(old('theme', $appearance['theme']) === 'dark')>
                                    Dark Mode
                                </option>
                            </select>

                            <div class="cw-hint">
                                Pilihan tema yang disimpan untuk konfigurasi sistem.
                            </div>
                        </div>

                        <div class="cw-field">
                            <label for="primary_color">
                                Warna Utama <span class="cw-required">*</span>
                            </label>

                            <div class="cw-color-row">
                                <input class="cw-color"
                                       type="color"
                                       id="primary_color"
                                       name="primary_color"
                                       value="{{ old('primary_color', $appearance['primary_color']) }}">

                                <span class="cw-color-value" id="colorValue">
                                    {{ old('primary_color', $appearance['primary_color']) }}
                                </span>
                            </div>

                            <div class="cw-hint">
                                Gunakan pemilih warna untuk menentukan warna utama.
                            </div>
                        </div>

                    </div>

                    <div class="cw-form-footer">
                        <button type="submit" class="cw-button cw-button-primary">
                            Simpan Tampilan
                        </button>
                    </div>

                </form>
            </section>

            <!-- TAB REGIONAL -->
            <section class="cw-section" id="tab-regional">

                <div class="cw-section-heading">
                    <h2>Pengaturan Regional</h2>
                    <p>
                        Atur zona waktu, format tanggal, dan bahasa
                        yang akan digunakan sebagai preferensi sistem.
                    </p>
                </div>

                <form class="cw-form"
                      method="POST"
                      action="{{ route('dashboard.admin-cabang.website-settings.regional.update') }}">

                    @csrf
                    @method('PUT')

                    <div class="cw-form-grid">

                        <div class="cw-field">
                            <label for="timezone">
                                Zona Waktu <span class="cw-required">*</span>
                            </label>

                            <select class="cw-select" id="timezone" name="timezone" required>
                                @foreach(timezone_identifiers_list() as $timezone)
                                    <option value="{{ $timezone }}"
                                        @selected(old('timezone', $regional['timezone']) === $timezone)>
                                        {{ $timezone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="cw-field">
                            <label for="date_format">
                                Format Tanggal <span class="cw-required">*</span>
                            </label>

                            <select class="cw-select" id="date_format" name="date_format" required>
                                <option value="d/m/Y"
                                    @selected(old('date_format', $regional['date_format']) === 'd/m/Y')>
                                    31/12/2026
                                </option>

                                <option value="d-m-Y"
                                    @selected(old('date_format', $regional['date_format']) === 'd-m-Y')>
                                    31-12-2026
                                </option>

                                <option value="Y-m-d"
                                    @selected(old('date_format', $regional['date_format']) === 'Y-m-d')>
                                    2026-12-31
                                </option>

                                <option value="d M Y"
                                    @selected(old('date_format', $regional['date_format']) === 'd M Y')>
                                    31 Des 2026
                                </option>

                                <option value="d F Y"
                                    @selected(old('date_format', $regional['date_format']) === 'd F Y')>
                                    31 Desember 2026
                                </option>
                            </select>
                        </div>

                        <div class="cw-field">
                            <label for="language">
                                Bahasa <span class="cw-required">*</span>
                            </label>

                            <select class="cw-select" id="language" name="language" required>
                                <option value="id"
                                    @selected(old('language', $regional['language']) === 'id')>
                                    Bahasa Indonesia
                                </option>

                                <option value="en"
                                    @selected(old('language', $regional['language']) === 'en')>
                                    English
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="cw-form-footer">
                        <button type="submit" class="cw-button cw-button-primary">
                            Simpan Regional
                        </button>
                    </div>

                </form>
            </section>

            <!-- TAB KEAMANAN -->
            <section class="cw-section" id="tab-security">

                <div class="cw-section-heading">
                    <h2>Keamanan Sistem</h2>
                    <p>
                        Informasi pengembangan fitur keamanan
                        dan perlindungan akses SIMASHTER.
                    </p>
                </div>

                <div class="cw-info-card">
                    <div class="cw-info-icon">♙</div>
                    <h3>Pengelolaan Keamanan</h3>
                    <p>
                        Konfigurasi keamanan lanjutan belum tersedia.
                        Pengaturan autentikasi, RBAC, session, audit,
                        dan perlindungan data tetap mengikuti mekanisme
                        keamanan yang sudah berjalan pada SIMASHTER.
                    </p>
                    <span class="cw-status-label">
                        Menggunakan konfigurasi keamanan saat ini
                    </span>
                </div>

            </section>

            <!-- TAB MAINTENANCE: konten dipisahkan ke partial agar mudah dirawat. -->
            @include('dashboard.pengaturan.partials.maintenance-tab')

        </main>
    </div>

    <footer class="cw-footer">
        SIMASHTER · PSHT Cabang Sleman
    </footer>

</div>

<script>
(function () {
    const root = document.getElementById('websiteConfiguration');

    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    // TAB NAVIGATION
    const tabs = root.querySelectorAll('.cw-tab');
    const sections = root.querySelectorAll('.cw-section');

    function activateTab(tabName) {
        tabs.forEach(tab => {
            tab.classList.toggle('active', tab.dataset.tab === tabName);
        });

        sections.forEach(section => {
            section.classList.toggle(
                'active',
                section.id === 'tab-' + tabName
            );
        });
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            activateTab(tab.dataset.tab);
        });
    });

    // COLOR PREVIEW
    const colorInput = root.querySelector('#primary_color');
    const colorValue = root.querySelector('#colorValue');

    colorInput?.addEventListener('input', () => {
        colorValue.textContent = colorInput.value.toUpperCase();
    });

    // CLOSE PARENT WORKSPACE
    const closeButton = root.querySelector('#closeWebsiteWorkspace');

    closeButton?.addEventListener('click', () => {
        try {
            const parentClose = window.parent.document
                .getElementById('closeWorkspaceModal');

            if (parentClose) {
                parentClose.click();
                return;
            }
        } catch (error) {
            // Fallback jika halaman tidak berada dalam iframe yang sama.
        }

        if (window.history.length > 1) {
            window.history.back();
        }
    });

    // SUBMIT FEEDBACK
    root.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');

            if (button) {
                button.disabled = true;
                button.textContent = 'Menyimpan...';
            }
        });
    });

    // Pertahankan tab berdasarkan form yang mengalami error.
    @if($errors->any())
        @if(old('theme') !== null || old('primary_color') !== null)
            activateTab('appearance');
        @elseif(old('timezone') !== null || old('date_format') !== null || old('language') !== null)
            activateTab('regional');
        @else
            activateTab('identity');
        @endif
    @endif
})();
</script>

</body>
</html>
