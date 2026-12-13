<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Data Siswa - SIMASHTER</title>

    <style>
        * { box-sizing: border-box; }

        :root {
            --gold: #927000;
            --ink: #111;
            --line: #333;
            --muted: #555;
        }

        html, body { margin: 0; padding: 0; }
        body {
            background: #e9ebef;
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            line-height: 1.25;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 22px auto;
            padding: 10mm 14mm 9mm;
            background: #fff;
            box-shadow: 0 3px 18px rgba(0,0,0,.16);
            display: flex;
            flex-direction: column;
        }

        .toolbar {
            width: 210mm;
            margin: 16px auto -10px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }
        .toolbar button {
            border: 0;
            border-radius: 7px;
            padding: 9px 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-print { background: #e5b91c; color: #171717; }
        .btn-close { background: #303744; color: #fff; }

        .letterhead {
            width: 100%;
            display: block;
            height: auto;
            max-height: 34mm;
            object-fit: contain;
            object-position: center;
            margin: 0 auto 7mm;
        }

        .report-title {
            text-align: center;
            margin: 0 0 7mm;
        }
        .report-title h1 {
            margin: 0 0 2px;
            color: var(--gold);
            font-size: 19pt;
            line-height: 1.1;
            font-weight: 800;
            text-transform: uppercase;
        }
        .report-title p {
            margin: 0;
            font-size: 15pt;
            font-weight: 800;
            text-transform: uppercase;
        }

        .section { margin: 0 0 4mm; }
        .section-title {
            color: var(--gold);
            font-size: 14pt;
            font-weight: 800;
            margin: 0 0 2.5mm;
            text-transform: uppercase;
        }
        .rule {
            height: 0;
            border: 0;
            border-top: 1.5px solid var(--line);
            margin: 3mm 0 4mm;
        }

        .identity-layout {
            display: grid;
            grid-template-columns: 48mm minmax(0, 1fr);
            gap: 5mm;
            align-items: stretch;
        }
        .student-photo, .photo-placeholder {
            width: 48mm;
            height: 59mm;
            border: 1.4px solid #111;
            border-radius: 3mm;
            object-fit: cover;
            object-position: center top;
            display: block;
            background: #f4f4f4;
        }
        .photo-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #555;
            padding: 5mm;
        }

        .identity-content {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
        }
        .primary-name { margin-bottom: 1.5mm; }
        .label {
            display: block;
            font-size: 11pt;
            font-style: italic;
            margin-bottom: .5mm;
        }
        .value {
            display: block;
            font-size: 12pt;
            line-height: 1.12;
            font-weight: 700;
            overflow-wrap: anywhere;
        }
        .nis-line { margin-bottom: 2mm; }
        .identity-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5mm;
        }
        .field { min-width: 0; margin-bottom: 2.1mm; }
        .field:last-child { margin-bottom: 0; }
        .field .label { font-size: 10.5pt; }
        .field .value { font-size: 11.5pt; }

        .data-grid {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            column-gap: 12mm;
            row-gap: 3mm;
        }
        .data-grid .field { margin: 0; min-height: 8mm; }
        .data-grid .label { font-size: 10.5pt; }
        .data-grid .value { font-size: 11pt; }

        .footer {
            margin-top: auto;
            padding-top: 8mm;
            text-align: center;
            font-size: 9pt;
            font-weight: 700;
        }

        @media (max-width: 760px) {
            .toolbar { width: calc(100% - 20px); margin: 10px auto; }
            .page {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 18px;
                box-shadow: none;
            }
            .letterhead { max-height: none; margin-bottom: 22px; }
            .report-title h1 { font-size: 18px; }
            .report-title p { font-size: 14px; }
            .identity-layout { grid-template-columns: 112px minmax(0, 1fr); gap: 12px; }
            .student-photo, .photo-placeholder { width: 112px; height: 140px; }
            .identity-columns { gap: 10px; }
            .label, .field .label { font-size: 11px; }
            .value, .field .value { font-size: 12px; }
            .data-grid { column-gap: 18px; }
        }

        @media (max-width: 480px) {
            .page { padding: 14px; }
            .identity-layout { grid-template-columns: 92px minmax(0, 1fr); gap: 10px; }
            .student-photo, .photo-placeholder { width: 92px; height: 118px; }
            .identity-columns { grid-template-columns: 1fr 1fr; gap: 8px; }
            .data-grid { grid-template-columns: 1fr 1fr; column-gap: 12px; }
            .section-title { font-size: 12px; }
            .report-title { margin-bottom: 22px; }
        }

        @page { size: A4 portrait; margin: 0; }
        @media print {
            html, body {
                width: 210mm !important;
                height: 297mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .toolbar { display: none !important; }
            .page {
                width: 210mm !important;
                height: 297mm !important;
                min-height: 297mm !important;
                margin: 0 !important;
                padding: 9mm 14mm 8mm !important;
                box-shadow: none !important;
                overflow: hidden !important;
                page-break-after: avoid !important;
                break-after: avoid-page !important;
            }
            .letterhead {
                max-height: 34mm !important;
                margin-bottom: 6mm !important;
            }
            .report-title { margin-bottom: 6mm !important; }
            .report-title h1 { font-size: 18pt !important; }
            .report-title p { font-size: 14pt !important; }
            .section { margin-bottom: 3.5mm !important; }
            .section-title { font-size: 13pt !important; margin-bottom: 2mm !important; }
            .identity-layout { grid-template-columns: 47mm minmax(0, 1fr) !important; gap: 5mm !important; }
            .student-photo, .photo-placeholder { width: 47mm !important; height: 57mm !important; }
            .label { font-size: 10.5pt !important; }
            .value { font-size: 11.5pt !important; }
            .field { margin-bottom: 1.7mm !important; }
            .field .label { font-size: 10pt !important; }
            .field .value { font-size: 10.8pt !important; }
            .data-grid { column-gap: 10mm !important; row-gap: 2.5mm !important; }
            .data-grid .field { min-height: 7mm !important; }
            .rule { margin: 2.5mm 0 3.5mm !important; }
            .footer { padding-top: 5mm !important; font-size: 8.5pt !important; }
            .section, .identity-layout, .data-grid, .field { break-inside: avoid !important; page-break-inside: avoid !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn-print" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        <button class="btn-close" type="button" onclick="window.close()">Tutup</button>
    </div>

    <main class="page">
        <img class="letterhead" src="{{ asset('images/Kop Surat PSHT.png') }}" alt="Kop Surat PSHT">

        <header class="report-title">
            <h1>Details Data Siswa</h1>
            <p>PSHT Cabang Kabupaten Sleman</p>
        </header>

        <section class="section">
            <h2 class="section-title">A. Identitas Pribadi</h2>
            <div class="identity-layout">
                @php
                    // Gunakan endpoint privat sesuai role agar foto tidak diakses
                    // langsung melalui URL public/storage.
                    $isAdminRanting = auth()->user()?->role?->name === 'admin_ranting';
                    $studentRoutePrefix = $isAdminRanting
                        ? 'dashboard.admin-ranting.siswa'
                        : 'dashboard.admin-cabang.siswa';
                    $studentPhotoUrl = $student->photo_path
                        ? route($studentRoutePrefix . '.photo', $student->id)
                        : null;
                @endphp

                @if($studentPhotoUrl)
                    <img class="student-photo"
                         src="{{ $studentPhotoUrl }}"
                         alt="Foto {{ $student->full_name }}">
                @else
                    <div class="photo-placeholder">Foto siswa belum tersedia</div>
                @endif

                <div class="identity-content">
                    <div>
                        <div class="primary-name">
                            <span class="label">Nama Lengkap:</span>
                            <strong class="value">{{ $student->full_name ?? '-' }}</strong>
                        </div>
                        <div class="nis-line">
                            <span class="label">NIS (Nomor Induk Siswa):</span>
                            <strong class="value">{{ $student->nis ?? '-' }}</strong>
                        </div>
                    </div>

                    <div class="identity-columns">
                        <div>
                            <div class="field">
                                <span class="label">Tanggal Lahir:</span>
                                <strong class="value">{{ $student->birth_date?->format('d-m-Y') ?? '-' }}</strong>
                            </div>
                            <div class="field">
                                <span class="label">NIK:</span>
                                <strong class="value">{{ $student->nik ?? '-' }}</strong>
                            </div>
                            <div class="field">
                                <span class="label">Weton:</span>
                                <strong class="value">{{ $student->weton ?? '-' }}</strong>
                            </div>
                        </div>
                        <div>
                            <div class="field">
                                <span class="label">Agama:</span>
                                <strong class="value">{{ $student->religion ?? '-' }}</strong>
                            </div>
                            <div class="field">
                                <span class="label">Pendidikan:</span>
                                <strong class="value">{{ $student->education ?? '-' }}</strong>
                            </div>
                            <div class="field">
                                <span class="label">Pekerjaan:</span>
                                <strong class="value">{{ $student->occupation ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr class="rule">

        <section class="section">
            <h2 class="section-title">B. Kontak dan Alamat</h2>
            <div class="data-grid">
                <div class="field">
                    <span class="label">Nomor Telepon:</span>
                    <strong class="value">{{ $student->phone ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Rayon:</span>
                    <strong class="value">{{ $student->rayon?->rayon_name ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Alamat:</span>
                    <strong class="value">{{ $student->address ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Periode Akademik:</span>
                    <strong class="value">{{ $student->academicPeriod?->period_name ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Kecamatan:</span>
                    <strong class="value">{{ $student->district ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Tanggal Data dibuat:</span>
                    <strong class="value">{{ $student->created_at?->format('d-m-Y') ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Provinsi:</span>
                    <strong class="value">{{ $student->province ?? '-' }}</strong>
                </div>
                <div class="field"></div>
            </div>
        </section>

        <hr class="rule">

        <section class="section">
            <h2 class="section-title">C. Data Organisasi</h2>
            <div class="data-grid">
                <div class="field">
                    <span class="label">Ranting / Komisariat:</span>
                    <strong class="value">{{ $student->organizationalUnit?->unit_name ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Email:</span>
                    <strong class="value">{{ $student->email ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Tingkatan Saat Ini:</span>
                    <strong class="value">{{ $student->currentLevel?->level_name ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Desa/Kelurahan:</span>
                    <strong class="value">{{ $student->village ?? '-' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Status Profil:</span>
                    <strong class="value">{{ $student->profile_completed_at ? 'Profil lengkap' : 'Profil belum lengkap' }}</strong>
                </div>
                <div class="field">
                    <span class="label">Kabupaten:</span>
                    <strong class="value">{{ $student->regency ?? '-' }}</strong>
                </div>
            </div>
        </section>

        <footer class="footer">
            Copyright @ SIMASHTER - PSHT Cabang Sleman 2026 {{ date('Y') }}
        </footer>
    </main>
</body>
</html>
