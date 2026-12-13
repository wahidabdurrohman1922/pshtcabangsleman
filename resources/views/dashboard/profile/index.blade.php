{{-- DOKUMENTASI SIMASHTER: Halaman Profil dan Kontak. Komentar menjelaskan fungsi tiap bagian; tidak mengubah route, validasi, atau nama field. --}}
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Administrator | SIMASHTER</title>
    <style>
        :root{color-scheme:dark;--bg:#111218;--surface:#191b23;--surface2:#20232d;--text:#f4f4f7;--muted:#a4a8b5;--border:rgba(255,255,255,.1);--accent:#e21f26;--gold:#ffdf00}
        html[data-theme="light"]{color-scheme:light;--bg:#f2f3f7;--surface:#fff;--surface2:#f4f5f9;--text:#202331;--muted:#73798a;--border:rgba(20,25,40,.12);--accent:#c91f28;--gold:#b98a00}
        html[data-theme="color"]{color-scheme:dark;--bg:#111126;--surface:#1d1b3b;--surface2:#28234b;--text:#f7f3ff;--muted:#b9b1d5;--border:rgba(210,190,255,.14);--accent:#e83a68;--gold:#f6d34b}
        *{box-sizing:border-box}
        html,body{width:100%;height:100%;margin:0;overflow:hidden}
        body{background:var(--bg);color:var(--text);font-family:Inter,"DM Sans",Arial,sans-serif;-webkit-font-smoothing:antialiased}
        button,input{font:inherit}
        .wrap{width:min(840px,100%);height:100dvh;max-height:100dvh;margin:0 auto;padding:12px;display:grid;grid-template-columns:210px minmax(0,1fr);gap:12px;overflow:hidden}
        .layout{display:contents}
        .card{min-width:0;min-height:0;overflow:hidden;background:var(--surface);border:1px solid var(--border);border-radius:16px;box-shadow:0 18px 45px rgba(0,0,0,.2)}
        .identity{padding:16px 13px;display:flex;flex-direction:column;align-items:center;text-align:center}
        .photo{width:142px;height:142px;flex:0 0 auto;margin:0 auto 12px;border-radius:22px;overflow:hidden;display:grid;place-items:center;background:linear-gradient(145deg,#c52b35,#70202d);font-size:42px;font-weight:800;color:#fff;box-shadow:0 8px 22px rgba(0,0,0,.2)}
        .photo img{width:100%;height:100%;object-fit:cover}
        .identity h2{max-width:100%;font-size:14px;line-height:1.3;margin:0 0 5px;overflow-wrap:anywhere}
        .role{color:var(--gold);font-size:11px;font-weight:800}
        .username{margin-top:6px;color:var(--muted);font-size:10px}
        .unit{width:100%;margin-top:14px;padding:10px 11px;border-radius:10px;background:var(--surface2);text-align:left;border:1px solid var(--border)}
        .unit small{display:block;color:var(--muted);font-size:8px;margin-bottom:4px;letter-spacing:.6px}
        .unit strong{display:block;font-size:11px;line-height:1.4;overflow-wrap:anywhere}
        .unit .rayon{margin-top:4px;color:var(--muted);font-size:9px}
        .photo-actions{width:100%;display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-top:13px}
        .btn,.file-label{min-width:0;display:inline-flex;justify-content:center;align-items:center;padding:9px 8px;border:1px solid transparent;border-radius:9px;background:var(--accent);color:#fff;font-size:10px;font-weight:800;cursor:pointer;text-decoration:none;white-space:nowrap;transition:transform .18s ease,box-shadow .18s ease,background .18s ease,border-color .18s ease,filter .18s ease}
        .btn:hover,.file-label:hover{transform:translateY(-2px);background:#ff3038;box-shadow:0 8px 18px rgba(226,31,38,.28);filter:saturate(1.15)}
        .btn:active,.file-label:active{transform:scale(.97)}
        .btn:focus-visible,.file-label:focus-visible{outline:3px solid rgba(255,223,0,.55);outline-offset:2px}
        .btn.danger{grid-column:1/-1;background:transparent;color:#ff777d;border-color:rgba(255,90,100,.4)}
        .btn.danger:hover{background:rgba(226,31,38,.13);border-color:#ff3038}
        .file-input{display:none}
        .hint{font-size:8px;color:var(--muted);line-height:1.4}
        .photo-hint{margin:8px 0 0}
        .content{padding:15px 18px;display:flex;flex-direction:column}
        .section-head{flex:0 0 auto;display:flex;flex-direction:column;align-items:stretch;text-align:left;margin-bottom:9px;padding-bottom:9px;border-bottom:1px solid var(--border)}
        .section-head h3{font-size:12px;margin:0}
        .section-head p{font-size:9px;color:var(--muted);margin:4px 0 0}
        .profile-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:10px}
        .profile-heading-copy{min-width:0}
        .profile-eyebrow{color:var(--gold);font-size:10px;font-weight:900;letter-spacing:.7px;text-transform:uppercase;margin-bottom:3px}
        .profile-title{font-size:21px;line-height:1.1;margin:0;font-weight:850}
        .profile-subtitle{font-size:10px;color:var(--muted);margin:4px 0 0}
        .brand-logo-wrap{height:116px;display:flex;align-items:center;justify-content:center;overflow:hidden;margin:0 0 5px}
        .brand-logo{display:block;width:min(390px,92%);height:112px;max-width:100%;object-fit:contain;object-position:center;filter:drop-shadow(0 5px 8px rgba(0,0,0,.18))}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:10px 12px;min-width:0}
        .field{display:grid;gap:5px;min-width:0}
        .field.full{grid-column:1/-1}
        label{font-size:10px;font-weight:750;color:var(--muted)}
        input{width:100%;min-width:0;height:36px;padding:8px 11px;border-radius:9px;border:1px solid var(--border);background:var(--surface2);color:var(--text);outline:none;font-size:11px;transition:border-color .18s ease,box-shadow .18s ease,transform .18s ease,background .18s ease}
        input:hover{border-color:rgba(255,255,255,.25);background:var(--surface)}
        input:focus{border-color:#ff3038;box-shadow:0 0 0 3px rgba(226,31,38,.16);transform:translateY(-1px)}
        input[readonly]{opacity:.72;cursor:not-allowed}
        .readonly{min-height:36px;display:flex;align-items:center;min-width:0;overflow-wrap:anywhere;padding:8px 11px;border-radius:9px;border:1px solid var(--border);background:var(--surface2);font-size:11px}
        .field .hint{margin-top:-2px}
        .divider{height:1px;flex:0 0 auto;background:var(--border);margin:10px 0}
        .actions{display:flex;justify-content:flex-end;gap:8px;margin-top:auto}
        .btn.secondary{background:var(--surface2);border:1px solid var(--border);color:var(--text)}
        .btn.secondary:hover{background:var(--surface);border-color:rgba(255,255,255,.25);box-shadow:0 7px 16px rgba(0,0,0,.16)}
        .actions .btn{min-width:112px;padding:9px 12px}
        .notices{display:grid;gap:6px;margin-bottom:8px}
        .notice{display:flex;align-items:flex-start;gap:8px;padding:7px 9px;border-radius:8px;font-size:10px;line-height:1.35}
        .success{background:rgba(40,160,100,.12);border:1px solid rgba(40,160,100,.25);color:#72d6a5}
        .error{background:rgba(214,40,40,.1);border:1px solid rgba(214,40,40,.25);color:#ff9292}
        .notice-icon{font-size:13px;font-weight:800}.notice ul{margin:4px 0 0 15px;padding:0}
        @media(max-height:690px){
            .wrap{padding:8px;gap:8px}
            .identity{padding:10px}
            .photo{width:112px;height:112px;margin-bottom:8px;border-radius:17px}
            .unit{margin-top:9px;padding:8px}
            .photo-actions{margin-top:9px;gap:5px}
            .btn,.file-label{padding:7px 6px}
            .content{padding:10px 13px}
            .section-head{margin-bottom:6px;padding-bottom:6px}
            .brand-logo-wrap{height:85px;margin-bottom:2px}
            .brand-logo{height:82px}
            .profile-title{font-size:18px}
            .grid{gap:7px 10px}
            input,.readonly{height:32px;min-height:32px;padding:6px 9px}
            .divider{margin:7px 0}
        }
        @media(max-width:620px){
            .wrap{grid-template-columns:155px minmax(0,1fr);gap:7px;padding:7px}
            .identity{padding:9px 7px}
            .photo{width:95px;height:95px;border-radius:15px}
            .identity h2{font-size:11px}
            .role{font-size:9px}
            .username{font-size:9px}
            .unit{padding:7px;margin-top:7px}
            .unit strong{font-size:9px}
            .content{padding:9px}
            .profile-title{font-size:17px}
            .profile-eyebrow{font-size:8px}
            .brand-logo-wrap{height:66px}
            .brand-logo{height:64px}
            .grid{gap:6px}
            label{font-size:9px}
            input,.readonly{height:30px;min-height:30px;font-size:9px}
            .actions .btn{min-width:0}
        }
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;animation:none!important}}
    </style>
</head>
<body>
<div class="wrap">


    <div class="layout">
        <aside class="card identity">
            <div class="photo">
                @if($profilePhoto)
                    <img src="{{ $profilePhoto }}" alt="Foto profil {{ $user->name }}">
                @else
                    {{ strtoupper(mb_substr($user->display_name ?: $user->name,0,1)) }}
                @endif
            </div>

            <h2>{{ $user->display_name ?: $user->name }}</h2>
            <div class="role">{{ $roleLabel }}</div>
            <div class="username">{{ '@'.$user->username }}</div>

            <div class="unit">
                <small>UNIT ORGANISASI</small>
                <strong>{{ $unitName }}</strong>
                @if($rayonName)
                    <div class="rayon">Rayon: {{ $rayonName }}</div>
                @endif
            </div>

            {{-- FORM FOTO: mengirim foto ke endpoint upload dengan proteksi CSRF dan multipart. --}}
<form class="photo-actions" method="POST"
                  action="{{ route('dashboard.profile.photo') }}"
                  enctype="multipart/form-data">
                @csrf
                <label class="file-label" for="photo">Pilih Foto</label>
                <input class="file-input" id="photo" name="photo" type="file"
                       accept="image/jpeg,image/png,image/webp" required>
                <button class="btn" type="submit">Unggah</button>
            </form>

            @if($profilePhoto)
                <form class="photo-actions" style="margin-top:6px"
                      method="POST" action="{{ route('dashboard.profile.photo.delete') }}"
                      onsubmit="return confirm('Hapus foto profil saat ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn danger" type="submit">Hapus Foto Profil</button>
                </form>
            @endif
            <p class="hint photo-hint">JPG, PNG, atau WEBP · Maksimal 2 MB.</p>
        </aside>

        <main class="card content">
            <div class="section-head">
                <div class="profile-heading">
                    <div class="profile-heading-copy">
                        <div class="profile-eyebrow">Pengaturan Profil Administrator</div>
                        <h1 class="profile-title">Profil dan Kontak</h1>
                        <p class="profile-subtitle">Kelola informasi pribadi administrator</p>
                    </div>
                </div>
                <div class="brand-logo-wrap">
                    <img class="brand-logo" src="{{ asset('images/logo-simashter.png') }}"
                         alt="SIMASHTER — Sistem Informasi Manajemen SH Terate"
                         onerror="this.style.display='none'">
                </div>
            </div>
    @if(session('success') || session('error') || $errors->any())
        <div class="notices">
            @if(session('success'))
                <div class="notice success" role="status">
                    <span class="notice-icon">✓</span><span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="notice error" role="alert">
                    <span class="notice-icon">!</span><span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="notice error" role="alert">
                    <span class="notice-icon">!</span>
                    <div><strong>Perubahan belum berhasil diproses.</strong>
                        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                </div>
            @endif
        </div>
    @endif

            <div class="section-head">
                <h3>Informasi Pribadi</h3>
                <p>Perubahan hanya berlaku untuk akun yang sedang login.</p>
            </div>

            {{-- FORM PROFIL: memperbarui nama, nama tampilan, email, dan nomor telepon milik akun aktif. --}}
<form method="POST" action="{{ route('dashboard.profile.update') }}"
                  style="display:flex;flex:1;min-height:0;flex-direction:column">
                @csrf
                @method('PUT')

                {{-- GRID INPUT: nama lengkap satu baris; field lain disusun dua kolom. --}}
<div class="grid">
                    <div class="field full">
                        <label for="name">Nama Lengkap</label>
                        <input id="name" name="name" type="text" maxlength="255"
                               value="{{ old('name',$user->name) }}" required>
                    </div>
                    <div class="field">
                        <label for="display_name">Nama Tampilan</label>
                        <input id="display_name" name="display_name" type="text"
                               maxlength="150" value="{{ old('display_name',$user->display_name) }}"
                               placeholder="Nama yang tampil di dashboard">
                    </div>
                    <div class="field">
                        <label for="username">Username</label>
                        <input id="username" type="text" value="{{ $user->username }}" readonly>
                        <span class="hint">Username tidak dapat diubah.</span>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" maxlength="255"
                               value="{{ old('email',$user->email) }}" required>
                    </div>
                    <div class="field">
                        <label for="phone">Nomor Telepon</label>
                        <input id="phone" name="phone" type="tel" maxlength="30"
                               value="{{ old('phone',$user->phone) }}"
                               placeholder="Contoh: 0812xxxxxxxx">
                    </div>
                    <div class="field">
                        <label>Jabatan / Role</label>
                        <div class="readonly">{{ $roleLabel }}</div>
                        <span class="hint">Role tidak dapat diubah dari profil.</span>
                    </div>
                    <div class="field">
                        <label>Unit Penugasan</label>
                        <div class="readonly">
                            {{ $unitName }}@if($rayonName) · {{ $rayonName }}@endif
                        </div>
                        <span class="hint">Unit dan Rayon tidak dapat diubah.</span>
                    </div>
                </div>

                <div class="divider"></div>
                {{-- AKSI FORM: Reset mengembalikan nilai awal; Simpan mengirim perubahan ke server. --}}
<div class="actions">
                    <button class="btn secondary" type="reset">Reset</button>
                    <button class="btn" type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
    // BAGIAN JAVASCRIPT: fallback logo, sinkronisasi tema iframe, notifikasi, dan nama file foto.
    // Jika logo tidak tersedia, tampilkan wordmark teks sebagai fallback.
    document.querySelectorAll('.brand-logo').forEach((logo) => {
        logo.addEventListener('error', () => {
            const fallback = document.createElement('div');
            fallback.className = 'brand-fallback';
            fallback.innerHTML = 'SIMA<span>SH</span>TER';
            logo.parentElement.appendChild(fallback);
            logo.remove();
        }, { once: true });
    });

    // Samakan tema dengan dashboard induk jika halaman berjalan di Workspace iframe.
    // Ambil tema dari dashboard induk; akses dibungkus try/catch untuk kondisi iframe lintas-origin.
    try {
        const parentTheme = window.parent.document.documentElement.dataset.theme;
        document.documentElement.dataset.theme = parentTheme || 'dark';
    } catch (error) {
        document.documentElement.dataset.theme = 'dark';
    }

    // Pesan sukses menghilang otomatis. Pesan gagal/validasi tetap terlihat.
    // Hanya notifikasi sukses yang hilang otomatis; pesan error dibiarkan agar dapat dibaca.
    document.querySelectorAll('.notice.success').forEach((notice) => {
        window.setTimeout(() => {
            notice.style.transition = 'opacity .25s ease, transform .25s ease';
            notice.style.opacity = '0';
            notice.style.transform = 'translateY(-4px)';
            window.setTimeout(() => notice.remove(), 280);
        }, 5000);
    });

    // Tampilkan nama file yang dipilih tanpa menambah tinggi layout.
    const photoInput = document.getElementById('photo');
    if (photoInput) {
        photoInput.addEventListener('change', () => {
            const label = document.querySelector('label[for="photo"]');
            if (label && photoInput.files.length) {
                label.textContent = photoInput.files[0].name.length > 17
                    ? photoInput.files[0].name.slice(0, 14) + '…'
                    : photoInput.files[0].name;
            }
        });
    }
</script>
</body>
</html>
