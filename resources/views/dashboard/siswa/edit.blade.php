<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Siswa | SIMASHTER</title>
    <style>
        :root{--bg:#0b0d12;--panel:#151a24;--line:#303746;--text:#f4f6fa;--muted:#9aa4b5;--yellow:#f4c430;--red:#fb7185;--green:#4ade80}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--text);font:14px/1.55 Inter,Arial,sans-serif}.wrap{max-width:1120px;margin:auto;padding:24px 18px 45px}.top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:18px}.brand{display:flex;align-items:center;gap:13px}.logo{width:48px;height:48px;border-radius:14px;background:var(--yellow);color:#111;display:grid;place-items:center;font-weight:900;font-size:20px}.brand strong{font-size:20px;letter-spacing:.5px}.brand small{display:block;color:var(--muted);font-size:11px}.btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 15px;border:0;border-radius:9px;background:var(--yellow);color:#171717;text-decoration:none;font-weight:800;cursor:pointer}.btn.secondary{background:#293140;color:#fff;border:1px solid #3b4556}.card{background:var(--panel);border:1px solid var(--line);border-radius:16px;padding:25px}.card h1{font-size:22px;margin:0 0 4px}.muted{color:var(--muted);font-size:12px}.notice{padding:13px 15px;border-radius:10px;background:#282516;border:1px solid #6b5914;color:#f5df8a;margin:18px 0}.errors{padding:13px 16px;border-radius:10px;background:#351b22;border:1px solid #8c3545;color:#fecdd3;margin:15px 0}.section{color:var(--yellow);font-weight:900;letter-spacing:.6px;margin:24px 0 12px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}.field.full{grid-column:1/-1}label{display:block;font-weight:700;font-size:12px;margin-bottom:6px}input,select,textarea{width:100%;background:#0c1018;border:1px solid #394253;border-radius:8px;color:#f4f6fa;padding:10px 11px;font:inherit;min-height:42px}textarea{min-height:90px;resize:vertical}input:focus,select:focus,textarea:focus{outline:0;border-color:var(--yellow)}.hint{display:block;color:var(--muted);font-size:11px;margin-top:5px}.divider{height:1px;background:var(--line);margin:22px 0}.preview{display:flex;align-items:center;gap:13px;margin:8px 0 10px}.preview img{width:76px;height:92px;object-fit:cover;border-radius:9px;border:1px solid #465064}.file-link{color:#f5d34f;text-decoration:none;font-size:12px}.actions{display:flex;justify-content:flex-end;gap:10px;margin-top:24px}.weton{color:#f5d34f;font-size:12px;margin-top:5px}
        @media(max-width:650px){.wrap{padding:14px}.card{padding:17px}.grid{grid-template-columns:1fr}.top{align-items:flex-start;flex-direction:column}.field.full{grid-column:auto}.actions{flex-direction:column-reverse}.actions .btn{width:100%}}
    </style>
</head>
<body>
@php
    $isAdminCabang = auth()->user()?->role?->name === 'admin_cabang';
    $studentRoutePrefix = $isAdminCabang
        ? 'dashboard.admin-cabang.siswa'
        : 'dashboard.admin-ranting.siswa';

    $indexRoute = $studentRoutePrefix . '.index';
    $updateRoute = $studentRoutePrefix . '.update';

    // File siswa hanya ditampilkan melalui endpoint privat yang memeriksa hak akses.
    $studentPhotoUrl = $student->photo_path
        ? route($studentRoutePrefix . '.photo', $student->id)
        : null;

    $recommendationDocumentUrl = $student->recommendation_document_path
        ? route($studentRoutePrefix . '.recommendation-document', $student->id)
        : null;

    $currentUnitType = old('organizational_unit_id', $student->organizational_unit_id);
@endphp
<main class="wrap">
    <header class="top">
        <div class="brand"><div class="logo">SH</div><div><strong>SIMASHTER</strong><small>PSHT CABANG SLEMAN · YOGYAKARTA</small></div></div>
        <a class="btn secondary" href="{{ route($indexRoute) }}">← Kembali ke Data Siswa</a>
    </header>
    <section class="card">
        <h1>Edit Data Siswa</h1>
        <p class="muted">Perbarui informasi siswa. Kosongkan input foto atau dokumen jika tidak ingin mengganti file yang tersimpan.</p>
        @if($errors->any())
            <div class="errors"><strong>Periksa kembali data yang dimasukkan:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <div class="notice"><strong>Informasi:</strong><br>Foto dan dokumen lama akan tetap digunakan jika tidak ada file pengganti yang diunggah.</div>
        <form action="{{ route($updateRoute, $student->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="section">A. IDENTITAS SISWA</div>
            <div class="grid">
                <div class="field full"><label for="full_name">Nama Lengkap *</label><input id="full_name" name="full_name" value="{{ old('full_name', $student->full_name) }}" required></div>
                <div class="field"><label for="nik">NIK</label><input id="nik" name="nik" maxlength="16" value="{{ old('nik', $student->nik) }}"></div>
                <div class="field"><label for="gender">Jenis Kelamin *</label><select id="gender" name="gender" required><option value="">Pilih jenis kelamin</option><option value="MALE" @selected(old('gender', $student->gender)==='MALE')>Laki-laki</option><option value="FEMALE" @selected(old('gender', $student->gender)==='FEMALE')>Perempuan</option></select></div>
                <div class="field"><label for="birth_place">Tempat Lahir</label><input id="birth_place" name="birth_place" value="{{ old('birth_place', $student->birth_place) }}"></div>
                <div class="field"><label for="birth_date">Tanggal Lahir *</label><input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', optional($student->birth_date)->format('Y-m-d')) }}" required><div class="weton" id="weton_display">Weton: {{ $student->weton ?? '—' }}</div></div>
                <div class="field"><label for="religion">Agama</label><select id="religion" name="religion"><option value="">Pilih agama</option>@foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'] as $religion)<option value="{{ $religion }}" @selected(old('religion',$student->religion)===$religion)>{{ $religion }}</option>@endforeach</select></div>
                <div class="field"><label for="education">Pendidikan</label><input id="education" name="education" value="{{ old('education',$student->education) }}"></div>
                <div class="field"><label for="occupation">Pekerjaan</label><input id="occupation" name="occupation" value="{{ old('occupation',$student->occupation) }}"></div>
            </div>
            <div class="divider"></div>
            <div class="section">B. DATA ORGANISASI PSHT</div>
            <div class="grid">
                <div class="field"><label for="organizational_unit_id">Ranting / Komisariat *</label><select id="organizational_unit_id" name="organizational_unit_id" required><option value="">Pilih unit organisasi</option>@foreach($units as $unit)<option value="{{ $unit->id }}" data-unit-type="{{ $unit->unit_type }}" @selected(old('organizational_unit_id',$student->organizational_unit_id)==$unit->id)>{{ $unit->unit_name }} ({{ $unit->unit_type }})</option>@endforeach</select></div>
                <div class="field"><label for="rayon_id">Rayon</label><select id="rayon_id" name="rayon_id"><option value="">Pilih Rayon</option>@foreach($rayons as $rayon)<option value="{{ $rayon->id }}" data-unit-id="{{ $rayon->organizational_unit_id }}" @selected(old('rayon_id',$student->rayon_id)==$rayon->id)>{{ $rayon->rayon_name }}</option>@endforeach</select><span class="hint">Rayon hanya berlaku untuk unit Ranting. Komisariat tidak memiliki Rayon.</span></div>
                <div class="field"><label for="current_level_id">Tingkatan *</label><select id="current_level_id" name="current_level_id" required><option value="">Pilih tingkatan</option>@foreach($levels as $level)<option value="{{ $level->id }}" @selected(old('current_level_id',$student->current_level_id)==$level->id)>{{ $level->level_name }}</option>@endforeach</select></div>
                <div class="field"><label for="academic_period_id">Periode Akademik *</label><select id="academic_period_id" name="academic_period_id" required><option value="">Pilih periode</option>@foreach($academicPeriods as $period)<option value="{{ $period->id }}" @selected(old('academic_period_id',$student->academic_period_id)==$period->id)>{{ $period->period_name }}</option>@endforeach</select></div>
            </div>
            <div class="divider"></div>
            <div class="section">C. KONTAK SISWA</div>
            <div class="grid">
                <div class="field"><label for="phone">Nomor Telepon *</label><input id="phone" name="phone" value="{{ old('phone',$student->phone) }}" required></div>
                <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email',$student->email ?? $student->user?->email) }}"></div>
                <div class="field full"><label for="address">Alamat Lengkap *</label><textarea id="address" name="address" required>{{ old('address',$student->address) }}</textarea></div>
                <div class="field"><label for="village">Desa / Kelurahan *</label><input id="village" name="village" value="{{ old('village',$student->village) }}" required></div>
                <div class="field"><label for="district">Kecamatan *</label><input id="district" name="district" value="{{ old('district',$student->district) }}" required></div>
                <div class="field"><label for="regency">Kabupaten / Kota *</label><input id="regency" name="regency" value="{{ old('regency',$student->regency) }}" required></div>
                <div class="field"><label for="province">Provinsi *</label><input id="province" name="province" value="{{ old('province',$student->province) }}" required></div>
            </div>
            <div class="divider"></div>
            <div class="section">D. FOTO & DOKUMEN</div>
            <div class="grid">
                <div class="field">
                    <label for="photo">Foto Siswa (opsional)</label>
                    @if($studentPhotoUrl)<div class="preview"><img src="{{ $studentPhotoUrl }}" alt="Foto siswa saat ini" loading="lazy"><span class="muted">Foto saat ini tersimpan secara privat</span></div>@else<p class="muted">Belum ada foto.</p>@endif
                    <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png"><span class="hint">JPG, JPEG, PNG · Maksimal 2 MB.</span>
                </div>
                <div class="field">
                    <label for="recommendation_document">Dokumen Rekomendasi (opsional)</label>
                    @if($recommendationDocumentUrl)<p><a class="file-link" href="{{ $recommendationDocumentUrl }}" target="_blank" rel="noopener noreferrer">Lihat dokumen rekomendasi ↗</a></p>@else<p class="muted">Belum ada dokumen.</p>@endif
                    <input type="file" id="recommendation_document" name="recommendation_document" accept=".pdf,.jpg,.jpeg,.png"><span class="hint">PDF, JPG, JPEG, PNG · Maksimal 5 MB.</span>
                </div>
            </div>
            <div class="actions"><a href="{{ route($indexRoute) }}" class="btn secondary">Batal</a><button type="submit" class="btn">Simpan Perubahan</button></div>
        </form>
    </section>
</main>
<script>
(() => {
 const unit=document.getElementById('organizational_unit_id'), rayon=document.getElementById('rayon_id');
 const selectedRayon='{{ old('rayon_id',$student->rayon_id) }}';
 function filterRayons(){
   const opt=unit.options[unit.selectedIndex], type=opt?.dataset.unitType||'';
   const unitId=unit.value; let valid=false;
   [...rayon.options].forEach((o,i)=>{if(i===0)return; const show=type==='RANTING' && o.dataset.unitId===unitId; o.hidden=!show; if(show && o.value===String(selectedRayon)) valid=true;});
   if(type!=='RANTING'){rayon.value='';rayon.disabled=true;} else {rayon.disabled=false;if(!valid && ![...rayon.options].some(o=>o.value===rayon.value&&!o.hidden)) rayon.value='';}
 }
 unit.addEventListener('change',()=>{rayon.value='';filterRayons();}); filterRayons();
 const birth=document.getElementById('birth_date'), weton=document.getElementById('weton_display');
 const days=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'], pasaran=['Legi','Pahing','Pon','Wage','Kliwon'];
 function calc(){if(!birth.value){weton.textContent='Weton: —';return;}const d=new Date(birth.value+'T00:00:00Z');const ref=new Date('2000-01-01T00:00:00Z');const diff=Math.round((d-ref)/86400000);weton.textContent='Weton: '+days[d.getUTCDay()]+' '+pasaran[(diff%5+5)%5];}
 birth.addEventListener('change',calc);calc();
})();
</script>
</body>
</html>
