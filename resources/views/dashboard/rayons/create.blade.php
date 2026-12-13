<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah Rayon | SIMASHTER</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            color-scheme: dark;
            --bg: #101116;
            --surface: #191b23;
            --surface-2: #0d0e13;
            --surface-3: #292d39;
            --text: #ffffff;
            --muted: #003cff;
            --border: rgba(255,255,255,.08);
            --accent: #ff0000;
            --accent-2: #6df31f;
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

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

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
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-symbol {
            width: 43px; height: 43px; display: grid; place-items: center;
            color: white; font-family: 'Manrope', sans-serif; font-weight: 800;
            background: linear-gradient(145deg, #e13b3b, #8e151b); border-radius: 13px;
        }
        .brand-name { font-family: 'Manrope', sans-serif; font-size: 16px; font-weight: 800; letter-spacing: 1px; }
        .brand-sub { margin-top: 3px; color: var(--muted); font-size: 10px; letter-spacing: .7px; }
        .top-actions { display: flex; align-items: center; gap: 10px; }
        .top-link, .theme-button {
            padding: 10px 14px; color: var(--text); background: var(--surface-2);
            border: 1px solid var(--border); border-radius: 9px; font-size: 12px; cursor: pointer;
        }

        .main { width: min(1100px, 100%); margin: auto; padding: 32px 5%; }
        .breadcrumb { margin-bottom: 22px; color: var(--muted); font-size: 12px; }
        .breadcrumb a:hover { color: var(--accent-2); }
        .page-heading { margin-bottom: 25px; }
        .page-title { font-family: 'Manrope', sans-serif; font-size: clamp(22px, 3vw, 29px); font-weight: 800; }
        .page-description { margin-top: 7px; color: var(--muted); font-size: 13px; }

        .content-card {
            overflow: hidden; background: var(--surface); border: 1px solid var(--border);
            border-radius: 15px; box-shadow: var(--shadow);
        }
        .card-header { padding: 20px 22px; border-bottom: 1px solid var(--border); }
        .card-title { font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 800; }
        .card-subtitle { margin-top: 5px; color: var(--muted); font-size: 11px; }

        .form-body { padding: 24px 22px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 19px; }
        .field { min-width: 0; }
        .field-full { grid-column: 1 / -1; }
        .field label {
            display: block; margin-bottom: 8px; color: var(--text);
            font-size: 12px; font-weight: 700;
        }
        .required { color: #f87171; }
        .field input, .field select, .field textarea {
            width: 100%; min-width: 0; padding: 12px 13px;
            color: var(--text); background: var(--surface-2);
            border: 1px solid var(--border); border-radius: 9px;
            outline: none; font-size: 12px; transition: .2s ease;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            border-color: var(--accent); box-shadow: 0 0 0 3px rgba(214,40,40,.13);
        }
        .field select option { background: var(--surface); color: var(--text); }
        .field textarea { min-height: 105px; resize: vertical; }
        .field small { display: block; margin-top: 6px; color: var(--muted); font-size: 10px; line-height: 1.6; }
        .field-error { margin-top: 6px; color: #ff8585; font-size: 11px; }
        .input-invalid { border-color: #ef4444 !important; }

        .alert {
            padding: 13px 16px; margin: 18px 22px 0;
            border: 1px solid var(--border); border-radius: 10px; font-size: 12px;
        }
        .alert-error { color: #ff9292; background: rgba(220,50,50,.1); }
        .form-footer {
            display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 10px;
            padding: 18px 22px; background: var(--surface-2); border-top: 1px solid var(--border);
        }
        .button {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 11px 16px; border: 0; border-radius: 9px;
            font-size: 12px; font-weight: 700; cursor: pointer; transition: .2s ease;
        }
        .button:hover { transform: translateY(-2px); filter: brightness(1.08); }
        .button-primary { color: white; background: linear-gradient(100deg, #d62828, #941b26); box-shadow: 0 7px 20px rgba(190,30,40,.2); }
        .button-secondary { color: var(--text); background: var(--surface-3); border: 1px solid var(--border); }
        .footer { padding: 28px 0 10px; color: var(--muted); text-align: center; font-size: 10px; }

        @media(max-width: 650px) {
            .topbar { padding: 13px 4%; }
            .main { padding: 23px 4%; }
            .brand-sub { font-size: 8px; }
            .top-link, .theme-button { font-size: 10px; padding: 9px; }
            .form-grid { grid-template-columns: 1fr; }
            .field-full { grid-column: auto; }
            .form-body { padding: 19px 16px; }
            .card-header { padding: 18px 16px; }
            .form-footer { padding: 16px; }
            .form-footer .button { flex: 1; }
        }
        @media(max-width: 400px) {
            .brand-name { font-size: 13px; }
            .brand-symbol { width: 37px; height: 37px; }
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
            <a href="{{ route('dashboard.admin-cabang.rayons.index') }}" class="top-link">← Kembali</a>
            <button type="button" class="theme-button" id="themeButton">◐ Tema</button>
        </div>
    </header>

    <main class="main">
        <div class="breadcrumb">
            <a href="{{ route('dashboard.admin-cabang.index') }}">Dashboard</a>
            &nbsp; / &nbsp;
            <a href="{{ route('dashboard.admin-cabang.rayons.index') }}">Data Rayon</a>
            &nbsp; / &nbsp; <strong>Tambah Rayon</strong>
        </div>

        <div class="page-heading">
            <h1 class="page-title">Tambah Data Rayon</h1>
            <p class="page-description">Masukkan informasi Rayon dan tentukan Ranting induk yang menaunginya.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul style="padding-left:18px; margin-top:7px; line-height:1.7;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="content-card">
            <div class="card-header">
                <h2 class="card-title">Informasi Rayon</h2>
                <p class="card-subtitle">Kolom bertanda <span class="required">*</span> wajib diisi.</p>
            </div>

            <form action="{{ route('dashboard.admin-cabang.rayons.store') }}" method="POST">
                @csrf

                <div class="form-body">
                    <div class="form-grid">
                        <div class="field">
                            <label for="rayon_code">Kode Rayon <span class="required">*</span></label>
                            <input
                                type="text"
                                id="rayon_code"
                                name="rayon_code"
                                value="{{ old('rayon_code') }}"
                                maxlength="50"
                                placeholder="Contoh: RYN-SLM-001"
                                class="@error('rayon_code') input-invalid @enderror"
                                required
                            >
                            <small>Kode harus unik dan tidak boleh sama dengan Rayon lain.</small>
                            @error('rayon_code') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label for="rayon_name">Nama Rayon <span class="required">*</span></label>
                            <input
                                type="text"
                                id="rayon_name"
                                name="rayon_name"
                                value="{{ old('rayon_name') }}"
                                maxlength="150"
                                placeholder="Masukkan nama Rayon"
                                class="@error('rayon_name') input-invalid @enderror"
                                required
                            >
                            @error('rayon_name') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field field-full">
                            <label for="organizational_unit_id">Ranting Induk <span class="required">*</span></label>
                            <select
                                id="organizational_unit_id"
                                name="organizational_unit_id"
                                class="@error('organizational_unit_id') input-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih Ranting Induk --</option>
                                @foreach($rantings as $ranting)
                                    <option
                                        value="{{ $ranting->id }}"
                                        @selected((string) old('organizational_unit_id') === (string) $ranting->id)
                                    >
                                        {{ $ranting->unit_name }}
                                    </option>
                                @endforeach
                            </select>
                            <small>Hanya Ranting aktif yang dapat dipilih. Komisariat tidak dapat menjadi induk Rayon.</small>
                            @error('organizational_unit_id') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label for="chairperson">Nama Ketua Rayon</label>
                            <input
                                type="text"
                                id="chairperson"
                                name="chairperson"
                                value="{{ old('chairperson') }}"
                                maxlength="150"
                                placeholder="Nama ketua Rayon"
                                class="@error('chairperson') input-invalid @enderror"
                            >
                            @error('chairperson') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label for="phone">Nomor Telepon</label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                maxlength="30"
                                placeholder="Contoh: 08xxxxxxxxxx"
                                class="@error('phone') input-invalid @enderror"
                            >
                            @error('phone') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label for="email">Alamat Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                maxlength="150"
                                placeholder="rayon@email.com"
                                class="@error('email') input-invalid @enderror"
                            >
                            @error('email') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label for="status">Status Rayon <span class="required">*</span></label>
                            <select id="status" name="status" required class="@error('status') input-invalid @enderror">
                                <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                                <option value="inactive" @selected(old('status') === 'inactive')>Tidak Aktif</option>
                            </select>
                            @error('status') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field field-full">
                            <label for="address">Alamat / Lokasi Rayon</label>
                            <textarea
                                id="address"
                                name="address"
                                placeholder="Masukkan alamat atau keterangan lokasi Rayon"
                                class="@error('address') input-invalid @enderror"
                            >{{ old('address') }}</textarea>
                            @error('address') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="form-footer">
                    <a href="{{ route('dashboard.admin-cabang.rayons.index') }}" class="button button-secondary">Batal</a>
                    <button type="submit" class="button button-primary">Simpan Data Rayon</button>
                </div>
            </form>
        </section>

        <footer class="footer">© 2026 SIMASHTER — KOMINFO PSHT Cabang Sleman</footer>
    </main>
</div>

<script>
    (() => {
        const themeButton = document.getElementById('themeButton');
        const allowedThemes = ['dark', 'light', 'color'];

        function applyTheme(theme) {
            const selectedTheme = allowedThemes.includes(theme) ? theme : 'dark';
            document.documentElement.dataset.theme = selectedTheme;

            try {
                localStorage.setItem('simashter-theme', selectedTheme);
            } catch (error) {
                // Tema tetap berlaku untuk sesi saat ini jika penyimpanan browser tidak tersedia.
            }

            const labels = {
                dark: '◐ Gelap',
                light: '☀ Terang',
                color: '✿ Full Color'
            };

            themeButton.textContent = labels[selectedTheme];
        }

        let savedTheme = 'dark';
        try {
            savedTheme = localStorage.getItem('simashter-theme') || 'dark';
        } catch (error) {}

        applyTheme(savedTheme);

        themeButton.addEventListener('click', () => {
            const currentTheme = document.documentElement.dataset.theme;
            const nextIndex = (allowedThemes.indexOf(currentTheme) + 1) % allowedThemes.length;
            applyTheme(allowedThemes[nextIndex]);
        });
    })();
</script>
</body>
</html>
