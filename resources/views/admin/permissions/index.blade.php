<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Hak Akses | SIMASHTER</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #0b0d12;
            --surface: #121620;
            --surface-2: #191f2b;
            --border: #283142;
            --text: #f2f4f8;
            --muted: #929bad;
            --accent: #e5b52e;
            --accent-soft: rgba(229,181,46,.12);
            --success: #26c281;
            --danger: #ef6262;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .container {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
            padding: 35px 0 60px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 38px;
        }

        .brand {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .brand span {
            color: var(--accent);
        }

        .back {
            color: var(--muted);
            text-decoration: none;
            border: 1px solid var(--border);
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 13px;
        }

        .back:hover {
            color: var(--text);
            border-color: var(--accent);
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 13px;
        }

        .heading {
            margin-bottom: 28px;
        }

        h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(25px, 4vw, 34px);
            font-weight: 800;
            margin-bottom: 9px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .notice {
            padding: 15px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .notice.success {
            background: rgba(38,194,129,.12);
            border: 1px solid rgba(38,194,129,.3);
            color: #68e5ad;
        }

        .notice.error {
            background: rgba(239,98,98,.1);
            border: 1px solid rgba(239,98,98,.3);
            color: #ff9292;
        }

        .role-selector {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .role-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 20px;
            cursor: pointer;
            transition: .2s;
        }

        .role-card.active {
            border-color: var(--accent);
            background: var(--accent-soft);
        }

        .role-card h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .role-card p {
            color: var(--muted);
            font-size: 12px;
        }

        .role-count {
            color: var(--accent);
            font-weight: 800;
            font-size: 25px;
            margin-top: 15px;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .panel-header {
            padding: 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .panel-header h2 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .panel-header p {
            font-size: 12px;
            color: var(--muted);
        }

        .permission-count {
            color: var(--accent);
            font-size: 12px;
            font-weight: 700;
        }

        .module {
            margin: 18px;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .module-header {
            padding: 15px 17px;
            background: var(--surface-2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .module-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .module-actions {
            display: flex;
            gap: 12px;
            font-size: 11px;
        }

        .module-actions button {
            background: none;
            border: none;
            color: var(--accent);
            cursor: pointer;
            font: inherit;
        }

        .permission-list {
            padding: 5px 17px;
        }

        .permission-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,.055);
            cursor: pointer;
        }

        .permission-item:last-child {
            border-bottom: none;
        }

        .permission-info strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .permission-info small {
            color: var(--muted);
            font-size: 11px;
        }

        .permission-item input {
            appearance: none;
            width: 19px;
            height: 19px;
            min-width: 19px;
            border: 1px solid #566176;
            border-radius: 5px;
            background: #10141c;
            cursor: pointer;
            position: relative;
        }

        .permission-item input:checked {
            background: var(--accent);
            border-color: var(--accent);
        }

        .permission-item input:checked::after {
            content: '✓';
            color: #171717;
            position: absolute;
            font-weight: 900;
            font-size: 14px;
            left: 3px;
            top: -1px;
        }

        .panel-footer {
            position: sticky;
            bottom: 0;
            background: rgba(18,22,32,.97);
            backdrop-filter: blur(12px);
            border-top: 1px solid var(--border);
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .footer-info {
            font-size: 12px;
            color: var(--muted);
        }

        .save-button {
            background: var(--accent);
            color: #171717;
            border: none;
            border-radius: 9px;
            padding: 13px 22px;
            font-weight: 800;
            cursor: pointer;
            font-family: inherit;
        }

        .save-button:hover {
            filter: brightness(1.08);
        }

        .save-button:disabled {
            opacity: .6;
            cursor: wait;
        }

        .empty {
            color: var(--muted);
            padding: 25px;
            text-align: center;
        }

        @media(max-width: 650px) {
            .container {
                width: min(100% - 24px, 1180px);
                padding-top: 22px;
            }

            .role-selector {
                grid-template-columns: 1fr;
            }

            .panel-header {
                align-items: flex-start;
            }

            .panel-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .save-button {
                width: 100%;
            }

            .module {
                margin: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="topbar">
        <div class="brand">SIMASHTER<span>.</span></div>

        <a href="{{ route('dashboard.admin-cabang.index') }}" class="back">
            ← Kembali ke Dashboard
        </a>
    </header>

    <div class="heading">
        <div class="breadcrumb">
            Dashboard / Pengaturan Sistem / Manajemen Hak Akses
        </div>

        <h1>Manajemen Hak Akses</h1>

        <p class="subtitle">
            Atur kewenangan Admin Ranting dan Admin Rayon
            sesuai kebutuhan organisasi PSHT Cabang Sleman.
        </p>
    </div>

    @if(session('success'))
        <div class="notice success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="notice error">
            <strong>Gagal menyimpan:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $roleLabels = [
            'admin_ranting' => 'Admin Ranting',
            'admin_rayon' => 'Admin Rayon',
        ];

        $moduleLabels = [
            'dashboard' => 'Dashboard',
            'students' => 'Manajemen Siswa',
            'organizations' => 'Manajemen Organisasi',
            'rayons' => 'Manajemen Rayon',
            'promotions' => 'Kenaikan Tingkat',
            'authorization' => 'Pengesahan',
            'finance' => 'Keuangan',
            'reports' => 'Laporan',
            'agendas' => 'Agenda',
            'accounts' => 'Manajemen Akun',
            'settings' => 'Pengaturan Sistem',
        ];
    @endphp

    <div class="role-selector">

        @foreach($roles as $role)

            <button
                type="button"
                class="role-card {{ $loop->first ? 'active' : '' }}"
                data-role="{{ $role->name }}"
                onclick="selectRole('{{ $role->name }}')"
            >

                <h3>{{ $roleLabels[$role->name] ?? $role->display_name }}</h3>

                <p>Konfigurasi hak akses pengguna</p>

                <div class="role-count">
                    {{ count($assignedPermissions[$role->name] ?? []) }}
                </div>

                <p>Permission aktif</p>

            </button>

        @endforeach

    </div>

    @foreach($roles as $role)

        <form
            method="POST"
            action="{{ route('dashboard.admin-cabang.permissions.update', $role->name) }}"
            class="permission-panel"
            id="panel-{{ $role->name }}"
            style="{{ $loop->first ? '' : 'display:none;' }}"
        >

            @csrf
            @method('PUT')

            <div class="panel">

                <div class="panel-header">

                    <div>
                        <h2>
                            {{ $roleLabels[$role->name] ?? $role->display_name }}
                        </h2>

                        <p>
                            Centang permission yang ingin diberikan kepada role ini.
                        </p>
                    </div>

                    <div class="permission-count">
                        <span class="checked-count">
                            {{ count($assignedPermissions[$role->name] ?? []) }}
                        </span>
                        / {{ $permissions->flatten()->count() }} AKTIF
                    </div>

                </div>

                @forelse($permissions as $module => $modulePermissions)

                    <section class="module">

                        <div class="module-header">

                            <div class="module-title">
                                {{ $moduleLabels[$module] ?? ucfirst($module) }}
                            </div>

                            <div class="module-actions">

                                <button
                                    type="button"
                                    onclick="setModule(this, true)"
                                >
                                    Pilih semua
                                </button>

                                <button
                                    type="button"
                                    onclick="setModule(this, false)"
                                >
                                    Kosongkan
                                </button>

                            </div>

                        </div>

                        <div class="permission-list">

                            @foreach($modulePermissions as $permission)

                                <label class="permission-item">

                                    <div class="permission-info">

                                        <strong>
                                            {{ $permission->name }}
                                        </strong>

                                        <small>
                                            {{ $permission->code }}
                                        </small>

                                    </div>

                                    <input
                                        type="checkbox"
                                        name="permission_ids[]"
                                        value="{{ $permission->id }}"
                                        {{ in_array(
                                            $permission->id,
                                            $assignedPermissions[$role->name] ?? []
                                        ) ? 'checked' : '' }}
                                    >

                                </label>

                            @endforeach

                        </div>

                    </section>

                @empty

                    <div class="empty">
                        Belum ada permission tersedia.
                    </div>

                @endforelse

                <div class="panel-footer">

                    <div class="footer-info">
                        Perubahan hanya berlaku untuk
                        {{ $roleLabels[$role->name] ?? $role->display_name }}.
                    </div>

                    <button type="submit" class="save-button">
                        Simpan Perubahan
                    </button>

                </div>

            </div>

        </form>

    @endforeach

</div>

<script>
    function selectRole(roleName) {

        document.querySelectorAll('.permission-panel')
            .forEach(panel => {
                panel.style.display = 'none';
            });

        document.querySelectorAll('.role-card')
            .forEach(card => {
                card.classList.remove('active');
            });

        const selectedPanel = document.getElementById('panel-' + roleName);
        const selectedCard = document.querySelector(
            '.role-card[data-role="' + roleName + '"]'
        );

        if (selectedPanel) selectedPanel.style.display = 'block';
        if (selectedCard) selectedCard.classList.add('active');
    }

    function setModule(button, checked) {

        const module = button.closest('.module');

        module.querySelectorAll('input[type="checkbox"]')
            .forEach(input => {
                input.checked = checked;
            });

        updateCount(button.closest('form'));
    }

    function updateCount(form) {

        const count = form.querySelectorAll(
            'input[name="permission_ids[]"]:checked'
        ).length;

        const counter = form.querySelector('.checked-count');

        if (counter) {
            counter.textContent = count;
        }
    }

    document.querySelectorAll('.permission-panel').forEach(form => {

        form.querySelectorAll('input[type="checkbox"]').forEach(input => {

            input.addEventListener('change', function() {
                updateCount(form);
            });

        });

        form.addEventListener('submit', function() {

            const button = form.querySelector('.save-button');

            button.disabled = true;
            button.textContent = 'Menyimpan...';

        });

    });
</script>

</body>
</html>
