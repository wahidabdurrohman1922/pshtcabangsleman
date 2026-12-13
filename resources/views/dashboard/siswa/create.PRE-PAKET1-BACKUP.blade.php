
@php
    $isAdminCabang = auth()->user()->role->name === 'admin_cabang';

    $studentIndexRoute = $isAdminCabang
        ? 'dashboard.admin-cabang.siswa.index'
        : 'dashboard.admin-ranting.siswa.index';

    $studentStoreRoute = $isAdminCabang
        ? 'dashboard.admin-cabang.siswa.store'
        : 'dashboard.admin-ranting.siswa.store';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - SIMASHTER</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #0b0e14;
            color: #e8edf5;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #f5c400;
            color: #111;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 20px;
        }

        .brand h1 {
            font-size: 20px;
            font-weight: 800;
        }

        .brand p {
            font-size: 12px;
            color: #8e9aab;
            margin-top: 4px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: none;
            padding: 12px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            transition: .2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-back {
            background: #202633;
            color: #e8edf5;
            border: 1px solid #343d4c;
        }

        .btn-primary {
            background: #f5c400;
            color: #111;
        }

        .btn-primary:hover {
            background: #ffda33;
        }

        .card {
            background: #151a23;
            border: 1px solid #273140;
            border-radius: 18px;
            padding: 28px;
            margin-bottom: 24px;
        }

        .card-header {
            margin-bottom: 25px;
            padding-bottom: 18px;
            border-bottom: 1px solid #273140;
        }

        .card-header h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .card-header p {
            color: #8e9aab;
            font-size: 13px;
            line-height: 1.6;
        }

        .section-title {
            font-size: 15px;
            font-weight: 800;
            color: #f5c400;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 700;
            color: #cbd5e1;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;
            background: #0d121a;
            border: 1px solid #303b4b;
            border-radius: 10px;
            color: #e8edf5;
            outline: none;
            font-size: 14px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #f5c400;
            box-shadow: 0 0 0 3px rgba(245, 196, 0, .08);
        }

        input::placeholder,
        textarea::placeholder {
            color: #677487;
        }

        select option {
            background: #151a23;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input[type="file"] {
            cursor: pointer;
        }

        .hint {
            font-size: 12px;
            color: #8e9aab;
            line-height: 1.5;
        }

        .divider {
            height: 1px;
            background: #273140;
            margin: 30px 0;
        }

        .notice {
            background: rgba(245, 196, 0, .08);
            border: 1px solid rgba(245, 196, 0, .25);
            color: #e8d68b;
            padding: 15px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .error-box {
            background: rgba(220, 38, 38, .12);
            border: 1px solid rgba(220, 38, 38, .35);
            color: #fca5a5;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.7;
        }

        .error-box ul {
            margin-top: 10px;
            padding-left: 20px;
        }

        .weton-display {
            padding: 12px;
            border: 1px solid #d4af37;
            border-radius: 10px;
            color: #d4af37;
            font-weight: bold;
            background: rgba(212, 175, 55, .08);
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-disabled {
            opacity: .65;
            cursor: not-allowed;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar > a {
                width: 100%;
            }

            .actions {
                flex-direction: column-reverse;
            }

            .actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="topbar">

        <div class="brand">
            <div class="brand-icon">SH</div>

            <div>
                <h1>SIMASHTER</h1>
                <p>PSHT CABANG SLEMAN - YOGYAKARTA</p>
            </div>
        </div>

        <a href="{{ route($studentIndexRoute) }}"
           class="btn btn-back">
            ← Kembali ke Data Siswa
        </a>

    </div>


    <!-- FORM CARD -->
    <div class="card">

        <div class="card-header">
            <h2>Tambah Siswa Baru</h2>

            <p>
                Formulir input data siswa PSHT Cabang Sleman.
                Seluruh data akan divalidasi sebelum disimpan ke database.
            </p>
        </div>


        <!-- INFORMASI ROLE -->
        <div class="notice">
            <strong>Informasi Hak Akses:</strong><br>

            @if ($isAdminCabang)
                Admin Cabang dapat menambahkan siswa pada seluruh wilayah
                organisasi, termasuk tingkat Sabuk Putih.
            @else
                Admin Ranting hanya dapat menambahkan siswa pada wilayah
                penugasannya dengan tingkatan Polos, Jambon, dan Hijau.
                Tingkat Sabuk Putih hanya dapat ditambahkan oleh Admin Cabang.
            @endif
        </div>


        <!-- FORM -->
        <form
            id="studentForm"
            action="{{ route($studentStoreRoute) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf


            <!-- ERROR VALIDASI -->
            @if ($errors->any())
                <div class="error-box">

                    <strong>
                        Periksa kembali data yang Anda masukkan:
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            <!-- A. IDENTITAS SISWA -->
            <div class="section-title">
                A. IDENTITAS SISWA
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="full_name">Nama Lengkap *</label>

                    <input
                        type="text"
                        name="full_name"
                        id="full_name"
                        placeholder="Masukkan nama lengkap siswa"
                        value="{{ old('full_name') }}"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="nik">NIK</label>

                    <input
                        type="text"
                        name="nik"
                        id="nik"
                        placeholder="16 digit NIK"
                        maxlength="16"
                        inputmode="numeric"
                        value="{{ old('nik') }}"
                    >

                    <span class="hint">
                        Masukkan 16 digit NIK jika tersedia.
                    </span>
                </div>


                <div class="form-group">
                    <label for="gender">Jenis Kelamin *</label>

                    <select name="gender" id="gender" required>

                        <option value="">Pilih jenis kelamin</option>

                        <option
                            value="MALE"
                            {{ old('gender') === 'MALE' ? 'selected' : '' }}
                        >
                            Laki-laki
                        </option>

                        <option
                            value="FEMALE"
                            {{ old('gender') === 'FEMALE' ? 'selected' : '' }}
                        >
                            Perempuan
                        </option>

                    </select>
                </div>


                <div class="form-group">
                    <label for="birth_place">Tempat Lahir *</label>

                    <input
                        type="text"
                        name="birth_place"
                        id="birth_place"
                        placeholder="Tempat lahir"
                        value="{{ old('birth_place') }}"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="birth_date">Tanggal Lahir *</label>

                    <input
                        type="date"
                        name="birth_date"
                        id="birth_date"
                        value="{{ old('birth_date') }}"
                        required
                    >

                    <div id="weton_display" class="weton-display">
                        Weton akan muncul otomatis
                    </div>
                </div>


                <div class="form-group">
                    <label for="religion">Agama</label>

                    <select name="religion" id="religion">

                        <option value="">Pilih agama</option>

                        @foreach ([
                            'Islam',
                            'Kristen',
                            'Katolik',
                            'Hindu',
                            'Buddha',
                            'Konghucu',
                            'Lainnya'
                        ] as $religion)

                            <option
                                value="{{ $religion }}"
                                {{ old('religion') === $religion ? 'selected' : '' }}
                            >
                                {{ $religion }}
                            </option>

                        @endforeach

                    </select>
                </div>


                <div class="form-group">
                    <label for="education">Pendidikan</label>

                    <input
                        type="text"
                        name="education"
                        id="education"
                        placeholder="Pendidikan saat ini"
                        value="{{ old('education') }}"
                    >
                </div>


                <div class="form-group">
                    <label for="occupation">Pekerjaan</label>

                    <input
                        type="text"
                        name="occupation"
                        id="occupation"
                        placeholder="Pekerjaan"
                        value="{{ old('occupation') }}"
                    >
                </div>

            </div>


            <div class="divider"></div>


            <!-- B. DATA ORGANISASI -->
            <div class="section-title">
                B. DATA ORGANISASI PSHT
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="organizational_unit_id">
                        Ranting / Komisariat *
                    </label>

                    <select
                        name="organizational_unit_id"
                        id="organizational_unit_id"
                        required
                    >

                        <option value="">
                            Pilih Ranting / Komisariat
                        </option>

                        @foreach ($units as $unit)

                            <option
                                value="{{ $unit->id }}"
                                data-unit-type="{{ $unit->unit_type }}"
                                {{ old('organizational_unit_id') == $unit->id ? 'selected' : '' }}
                            >
                                {{ $unit->unit_name }}
                                ({{ $unit->unit_type }})
                            </option>

                        @endforeach

                    </select>

                    <span class="hint">
                        Pilih unit organisasi siswa.
                    </span>
                </div>


                <div class="form-group">
                    <label for="rayon_id">Rayon</label>

                    <select
                        name="rayon_id"
                        id="rayon_id"
                        disabled
                    >

                        <option value="">
                            Pilih Ranting terlebih dahulu
                        </option>

                        @foreach ($rayons as $rayon)

                            <option
                                value="{{ $rayon->id }}"
                                data-unit-id="{{ $rayon->organizational_unit_id }}"
                            >
                                {{ $rayon->rayon_name }}
                            </option>

                        @endforeach

                    </select>

                    <span class="hint">
                        Rayon hanya ditampilkan sesuai Ranting yang dipilih.
                        Komisariat tidak memiliki Rayon.
                    </span>
                </div>


                <div class="form-group">
                    <label for="current_level_id">Tingkatan *</label>

                    <select
                        name="current_level_id"
                        id="current_level_id"
                        required
                    >

                        <option value="">Pilih Tingkatan</option>

                        @foreach ($levels as $level)

                            <option
                                value="{{ $level->id }}"
                                {{ old('current_level_id') == $level->id ? 'selected' : '' }}
                            >
                                {{ $level->level_name }}
                            </option>

                        @endforeach

                    </select>

                    <span class="hint">
                        @if ($isAdminCabang)
                            Admin Cabang dapat memilih semua tingkatan.
                        @else
                            Admin Ranting hanya dapat memilih Polos,
                            Jambon dan Hijau.
                        @endif
                    </span>
                </div>


                <div class="form-group">
                    <label for="jurusan_id">Jurusan *</label>

                    <select
                        name="jurusan_id"
                        id="jurusan_id"
                        required
                    >

                        <option value="">Pilih Jurusan</option>

                        @foreach ($jurusans as $jurusan)

                            <option
                                value="{{ $jurusan->id }}"
                                {{ old('jurusan_id') == $jurusan->id ? 'selected' : '' }}
                            >
                                {{ $jurusan->name }}
                            </option>

                        @endforeach

                    </select>
                </div>


                <div class="form-group full">
                    <label for="academic_period_id">
                        Periode Akademik *
                    </label>

                    <select
                        name="academic_period_id"
                        id="academic_period_id"
                        required
                    >

                        <option value="">
                            Pilih Periode Akademik Aktif
                        </option>

                        @foreach ($academicPeriods as $period)

                            <option
                                value="{{ $period->id }}"
                                {{ old('academic_period_id') == $period->id ? 'selected' : '' }}
                            >
                                {{ $period->period_name }}
                            </option>

                        @endforeach

                    </select>

                    <span class="hint">
                        Siswa akan dikaitkan dengan periode akademik yang aktif.
                    </span>
                </div>

            </div>


            <div class="divider"></div>


            <!-- C. KONTAK -->
            <div class="section-title">
                C. KONTAK SISWA
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="phone">Nomor HP</label>

                    <input
                        type="tel"
                        name="phone"
                        id="phone"
                        placeholder="Nomor telepon aktif"
                        value="{{ old('phone') }}"
                    >
                </div>


                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="Alamat email"
                        value="{{ old('email') }}"
                    >
                </div>

            </div>


            <div class="divider"></div>


            <!-- D. ALAMAT -->
            <div class="section-title">
                D. ALAMAT
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="address">Alamat Lengkap *</label>

                    <textarea
                        name="address"
                        id="address"
                        placeholder="Jalan, nomor rumah, RT/RW dan sebagainya"
                        required
                    >{{ old('address') }}</textarea>
                </div>


                <div class="form-group">
                    <label for="village">Desa / Kelurahan</label>

                    <input
                        type="text"
                        name="village"
                        id="village"
                        placeholder="Desa atau kelurahan"
                        value="{{ old('village') }}"
                    >
                </div>


                <div class="form-group">
                    <label for="district">Kecamatan</label>

                    <input
                        type="text"
                        name="district"
                        id="district"
                        placeholder="Kecamatan"
                        value="{{ old('district') }}"
                    >
                </div>


                <div class="form-group">
                    <label for="regency">Kabupaten</label>

                    <input
                        type="text"
                        name="regency"
                        id="regency"
                        placeholder="Kabupaten"
                        value="{{ old('regency') }}"
                    >
                </div>


                <div class="form-group">
                    <label for="province">Provinsi</label>

                    <input
                        type="text"
                        name="province"
                        id="province"
                        placeholder="Provinsi"
                        value="{{ old('province') }}"
                    >
                </div>

            </div>


            <div class="divider"></div>


            <!-- E. DOKUMEN DAN FOTO -->
            <div class="section-title">
                E. DOKUMEN & FOTO
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="photo">Foto Siswa</label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                    >

                    <span class="hint">
                        Format JPG, JPEG atau PNG. Maksimal 2 MB.
                    </span>
                </div>


                <div class="form-group">
                    <label for="recommendation_document">
                        Dokumen Rekomendasi
                    </label>

                    <input
                        type="file"
                        name="recommendation_document"
                        id="recommendation_document"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                    <span class="hint">
                        Format PDF, JPG, JPEG atau PNG. Maksimal 5 MB.
                    </span>
                </div>

            </div>


            <div class="divider"></div>


            <!-- TOMBOL -->
            <div class="actions">

                <a
                    href="{{ route($studentIndexRoute) }}"
                    class="btn btn-back"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="btn btn-primary"
                    id="submitStudent"
                >
                    Simpan Data Siswa
                </button>

            </div>

        </form>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | HITUNG WETON
    |--------------------------------------------------------------------------
    | Acuan: 1 Januari 2000 = Sabtu Legi
    */

    const birthInput = document.getElementById('birth_date');
    const wetonDisplay = document.getElementById('weton_display');

    const days = [
        'Minggu',
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu'
    ];

    const pasaran = [
        'Legi',
        'Pahing',
        'Pon',
        'Wage',
        'Kliwon'
    ];

    const reference = Date.UTC(2000, 0, 1);

    function calculateWeton(value) {

        if (!value) {
            wetonDisplay.textContent = 'Weton akan muncul otomatis';
            return;
        }

        const [y, m, d] = value.split('-').map(Number);

        const selected = Date.UTC(y, m - 1, d);
        const date = new Date(selected);

        if (
            date.getUTCFullYear() !== y ||
            date.getUTCMonth() !== m - 1 ||
            date.getUTCDate() !== d
        ) {
            wetonDisplay.textContent = 'Tanggal lahir tidak valid';
            return;
        }

        const dayName = days[date.getUTCDay()];

        const delta = Math.round(
            (selected - reference) / 86400000
        );

        const pasaranIndex = ((delta % 5) + 5) % 5;

        wetonDisplay.textContent =
            dayName + ' ' + pasaran[pasaranIndex];
    }

    birthInput.addEventListener('change', function () {
        calculateWeton(birthInput.value);
    });

    calculateWeton(birthInput.value);


    /*
    |--------------------------------------------------------------------------
    | FILTER RAYON BERDASARKAN RANTING
    |--------------------------------------------------------------------------
    */

    const unitSelect = document.getElementById('organizational_unit_id');
    const rayonSelect = document.getElementById('rayon_id');

    const allRayonOptions = Array.from(
        rayonSelect.querySelectorAll('option[data-unit-id]')
    );

    // Memulihkan Rayon lama jika validasi sebelumnya gagal.
    const oldRayonId = @json(old('rayon_id'));

    function filterRayons() {

        const selectedUnit = unitSelect.value;

        rayonSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';

        if (!selectedUnit) {

            placeholder.textContent =
                'Pilih Ranting terlebih dahulu';

            rayonSelect.appendChild(placeholder);
            rayonSelect.disabled = true;

            return;
        }

        const selectedOption =
            unitSelect.options[unitSelect.selectedIndex];

        const unitType = selectedOption
            ? selectedOption.dataset.unitType
            : '';

        // Komisariat tidak memiliki Rayon.
        if (unitType === 'KOMISARIAT') {

            placeholder.textContent =
                'Komisariat tidak memiliki Rayon';

            rayonSelect.appendChild(placeholder);
            rayonSelect.disabled = true;

            return;
        }

        placeholder.textContent = 'Pilih Rayon';

        rayonSelect.appendChild(placeholder);

        const matches = allRayonOptions.filter(function (option) {
            return option.dataset.unitId === selectedUnit;
        });

        matches.forEach(function (option) {

            const clonedOption = option.cloneNode(true);

            if (
                oldRayonId !== null &&
                oldRayonId !== '' &&
                String(clonedOption.value) === String(oldRayonId)
            ) {
                clonedOption.selected = true;
            }

            rayonSelect.appendChild(clonedOption);
        });

        rayonSelect.disabled = matches.length === 0;

        if (matches.length === 0) {
            placeholder.textContent = 'Rayon belum tersedia';
        }
    }

    unitSelect.addEventListener('change', function () {

        filterRayons();

        // Pilihan Rayon harus dipilih ulang ketika Ranting berubah.
        rayonSelect.value = '';

    });

    // Jalankan saat halaman pertama kali dibuka.
    filterRayons();


    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI SUBMIT DAN CEGAH KLIK GANDA
    |--------------------------------------------------------------------------
    */

    const studentForm = document.getElementById('studentForm');
    const submitButton = document.getElementById('submitStudent');

    studentForm.addEventListener('submit', function (event) {

        if (!studentForm.checkValidity()) {
            return;
        }

        if (submitButton.disabled) {
            event.preventDefault();
            return;
        }

        submitButton.disabled = true;
        submitButton.classList.add('btn-disabled');
        submitButton.textContent = 'Menyimpan Data...';

    });

});
</script>

</body>
</html>
