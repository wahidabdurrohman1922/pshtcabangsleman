<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rayon | SIMASHTER</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: #101116;
            color: #f1f1f5;
            min-height: 100vh;
        }

        :root {
            --bg: #101116;
            --card: #191b23;
            --input: #20232c;
            --border: #30333d;
            --text: #f1f1f5;
            --muted: #9ca3b3;
            --red: #cf202e;
            --red-hover: #e12a38;
        }

        body.light {
            --bg: #f3f4f6;
            --card: #ffffff;
            --input: #f5f6f8;
            --border: #d9dce3;
            --text: #1e293b;
            --muted: #64748b;
            background: var(--bg);
            color: var(--text);
        }

        body {
            background: var(--bg);
            color: var(--text);
        }

        .topbar {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 16px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: linear-gradient(145deg, #e33442, #a51020);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 16px;
            color: white;
        }

        .brand-name {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-sub {
            font-size: 10px;
            color: var(--muted);
            letter-spacing: 2px;
            margin-top: 3px;
        }

        .top-actions {
            display: flex;
            gap: 10px;
        }

        .top-actions a,
        .top-actions button {
            text-decoration: none;
            border: 1px solid var(--border);
            background: var(--input);
            color: var(--text);
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12px;
            cursor: pointer;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 22px;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: var(--red);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .card-description {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
        }

        .required {
            color: #f04452;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            background: var(--input);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            font-family: inherit;
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #cf202e;
            box-shadow: 0 0 0 3px rgba(207, 32, 46, .12);
        }

        input[readonly] {
            opacity: .8;
            cursor: not-allowed;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .hint {
            font-size: 11px;
            color: var(--muted);
        }

        .error {
            color: #ff6673;
            font-size: 12px;
        }

        .status-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--input);
            border: 1px solid var(--border);
            padding: 13px;
            border-radius: 10px;
        }

        .status-box select {
            border: none;
            padding: 0;
            background: transparent;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: .2s;
        }

        .btn-cancel {
            background: var(--input);
            border-color: var(--border);
            color: var(--text);
        }

        .btn-cancel:hover {
            opacity: .8;
        }

        .btn-save {
            background: var(--red);
            color: white;
        }

        .btn-save:hover {
            background: var(--red-hover);
        }

        .btn-save:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .alert {
            border-radius: 10px;
            padding: 13px 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-danger {
            background: rgba(220, 38, 38, .12);
            border: 1px solid rgba(220, 38, 38, .3);
            color: #ff8080;
        }

        .alert-success {
            background: rgba(22, 163, 74, .12);
            border: 1px solid rgba(22, 163, 74, .3);
            color: #4ade80;
        }

        footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 20px;
            margin-top: 25px;
        }

        /* Dialog konfirmasi */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .72);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 430px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, .4);
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from {
                transform: translateY(15px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(207, 32, 46, .15);
            color: #ff5664;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .modal h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .modal p {
            font-size: 13px;
            line-height: 1.7;
            color: var(--muted);
        }

        .modal-summary {
            background: var(--input);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px;
            margin: 15px 0;
            font-size: 13px;
            line-height: 1.7;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        @media(max-width: 700px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .page-heading {
                flex-direction: column;
            }

            .container {
                width: 94%;
            }

            .card {
                padding: 20px;
            }

            .topbar {
                padding: 14px 4%;
            }

            .brand-name {
                font-size: 14px;
            }

            .top-actions a,
            .top-actions button {
                padding: 9px;
                font-size: 11px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }

            .modal-actions {
                flex-direction: column-reverse;
            }

            .modal-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">
        <div class="brand-logo">SH</div>
        <div>
            <div class="brand-name">SIMASHTER</div>
            <div class="brand-sub">PSHT CABANG SLEMAN</div>
        </div>
    </div>

    <div class="top-actions">
        <a href="{{ route('dashboard.admin-cabang.index') }}">
            ← Dashboard
        </a>

        <button type="button" id="themeToggle">
            ◐ Tema
        </button>
    </div>
</header>

<main class="container">

    <div class="breadcrumb">
        <a href="{{ route('dashboard.admin-cabang.index') }}">Dashboard</a>
        &nbsp;/&nbsp;
        <a href="{{ route('dashboard.admin-cabang.rayons.index') }}">Data Rayon</a>
        &nbsp;/&nbsp;
        Edit Rayon
    </div>

    <div class="page-heading">
        <div>
            <h1>Edit Data Rayon</h1>
            <p>Perbarui informasi Rayon PSHT Cabang Sleman.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card">

        <div class="card-title">Informasi Rayon</div>

        <div class="card-description">
            Edit data Rayon dan pastikan informasi yang dimasukkan benar.
        </div>

        <form
            id="editRayonForm"
            action="{{ route('dashboard.admin-cabang.rayons.update', $rayon) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label for="rayon_code">
                        Kode Rayon
                    </label>

                    <input
                        type="text"
                        id="rayon_code"
                        name="rayon_code"
                        value="{{ old('rayon_code', $rayon->rayon_code) }}"
                        readonly
                    >

                    <span class="hint">
                        Kode Rayon bersifat permanen dan tidak dapat diubah melalui formulir ini.
                    </span>
                </div>

                <div class="form-group">
                    <label for="rayon_name">
                        Nama Rayon <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="rayon_name"
                        name="rayon_name"
                        value="{{ old('rayon_name', $rayon->rayon_name) }}"
                        required
                        maxlength="150"
                    >
                </div>

                <div class="form-group">
                    <label for="organizational_unit_id">
                        Ranting Induk <span class="required">*</span>
                    </label>

                    <select
                        id="organizational_unit_id"
                        name="organizational_unit_id"
                        required
                    >
                        <option value="">-- Pilih Ranting --</option>

                        @foreach($rantings as $ranting)
                            <option
                                value="{{ $ranting->id }}"
                                {{ (string)old('organizational_unit_id', $rayon->organizational_unit_id) === (string)$ranting->id ? 'selected' : '' }}
                            >
                                {{ $ranting->unit_name }}
                                ({{ $ranting->unit_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="chairperson">
                        Ketua Rayon
                    </label>

                    <input
                        type="text"
                        id="chairperson"
                        name="chairperson"
                        value="{{ old('chairperson', $rayon->chairperson) }}"
                        maxlength="150"
                    >
                </div>

                <div class="form-group">
                    <label for="phone">
                        Nomor Telepon
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $rayon->phone) }}"
                        maxlength="30"
                    >
                </div>

                <div class="form-group">
                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $rayon->email) }}"
                        maxlength="150"
                    >
                </div>

                <div class="form-group">
                    <label for="status">
                        Status Rayon <span class="required">*</span>
                    </label>

                    <select id="status" name="status" required>
                        <option
                            value="active"
                            {{ old('status', $rayon->status) === 'active' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="inactive"
                            {{ old('status', $rayon->status) === 'inactive' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="form-group full">
                    <label for="address">
                        Alamat Rayon
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Masukkan alamat Rayon..."
                    >{{ old('address', $rayon->address) }}</textarea>
                </div>

            </div>

            <div class="form-actions">

                <a
                    href="{{ route('dashboard.admin-cabang.rayons.index') }}"
                    class="btn btn-cancel"
                >
                    Batal
                </a>

                <button
                    type="button"
                    class="btn btn-save"
                    id="confirmOpen"
                >
                    <svg
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <path d="M17 21v-8H7v8"/>
                        <path d="M7 3v5h8"/>
                    </svg>
                    Simpan Perubahan
                </button>

            </div>
        </form>

    </section>

</main>

<footer>
    © {{ date('Y') }} SIMASHTER — KOMINFO PSHT Cabang Sleman
</footer>

<!-- MODAL KONFIRMASI -->
<div class="modal-overlay" id="confirmModal">

    <div class="modal">

        <div class="modal-icon">
            <svg
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="M12 9v4"/>
                <path d="M12 17h.01"/>
                <circle cx="12" cy="12" r="10"/>
            </svg>
        </div>

        <h3>Konfirmasi Perubahan Data</h3>

        <p>
            Yakin data sudah lengkap dan akan menyimpan, lur?
        </p>

        <div class="modal-summary" id="modalSummary">
            <!-- Ringkasan data akan ditampilkan oleh JavaScript -->
        </div>

        <p>
            Pastikan seluruh informasi sudah benar.
            Data akan diperbarui setelah kamu menekan tombol konfirmasi.
        </p>

        <div class="modal-actions">

            <button
                type="button"
                class="btn btn-cancel"
                id="cancelConfirm"
            >
                Periksa Kembali
            </button>

            <button
                type="button"
                class="btn btn-save"
                id="submitConfirm"
            >
                Ya, Simpan
            </button>

        </div>

    </div>
</div>

<script>
    // TEMA
    const themeToggle = document.getElementById('themeToggle');

    function applyTheme(theme) {
        document.body.classList.toggle('light', theme === 'light');
        themeToggle.textContent = theme === 'light' ? '◐ Dark' : '◐ Light';
    }

    const savedTheme = localStorage.getItem('simashter-theme') || 'dark';
    applyTheme(savedTheme);

    themeToggle.addEventListener('click', function () {
        const currentTheme = document.body.classList.contains('light')
            ? 'light'
            : 'dark';

        const newTheme = currentTheme === 'light' ? 'dark' : 'light';

        localStorage.setItem('simashter-theme', newTheme);
        applyTheme(newTheme);
    });

    // MODAL KONFIRMASI SIMPAN
    const form = document.getElementById('editRayonForm');
    const modal = document.getElementById('confirmModal');
    const confirmOpen = document.getElementById('confirmOpen');
    const cancelConfirm = document.getElementById('cancelConfirm');
    const submitConfirm = document.getElementById('submitConfirm');
    const modalSummary = document.getElementById('modalSummary');

    confirmOpen.addEventListener('click', function () {

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const nama = document.getElementById('rayon_name').value;
        const kode = document.getElementById('rayon_code').value;
        const rantingSelect = document.getElementById('organizational_unit_id');
        const ranting = rantingSelect.options[rantingSelect.selectedIndex].text;
        const ketua = document.getElementById('chairperson').value || '-';
        const statusSelect = document.getElementById('status');
        const status = statusSelect.options[statusSelect.selectedIndex].text;

        modalSummary.innerHTML = `
            <strong>Kode:</strong> ${escapeHtml(kode)}<br>
            <strong>Nama Rayon:</strong> ${escapeHtml(nama)}<br>
            <strong>Ranting Induk:</strong> ${escapeHtml(ranting)}<br>
            <strong>Ketua:</strong> ${escapeHtml(ketua)}<br>
            <strong>Status:</strong> ${escapeHtml(status)}
        `;

        modal.classList.add('show');
    });

    cancelConfirm.addEventListener('click', function () {
        modal.classList.remove('show');
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.classList.remove('show');
        }
    });

    submitConfirm.addEventListener('click', function () {
        submitConfirm.disabled = true;
        submitConfirm.textContent = 'Menyimpan...';
        form.submit();
    });

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[char];
        });
    }
</script>

</body>
</html>
