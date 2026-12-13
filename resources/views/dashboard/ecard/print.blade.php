<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Kartu {{ $student->full_name }} | SIMASHTER</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#eef0f5;color:#202536;font:14px Inter,Segoe UI,sans-serif}
        .tools{max-width:760px;margin:22px auto;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}
        .btn{padding:10px 14px;border-radius:9px;border:1px solid #ddd;background:#fff;color:#202536;text-decoration:none;font-weight:700;cursor:pointer}
        .btn:disabled{opacity:.5;cursor:not-allowed}.card{position:relative;overflow:hidden;width:min(760px,calc(100% - 28px));min-height:440px;margin:18px auto;padding:28px;color:#fff;border-radius:22px;background:radial-gradient(circle at 85% 5%,#d7a64b55,transparent 30%),linear-gradient(120deg,{{ $setting?->primary_color ?: '#771c27' }},{{ $setting?->secondary_color ?: '#211923' }});box-shadow:0 18px 55px #17203330}
        .head{display:flex;align-items:center;gap:14px;border-bottom:1px solid #ffffff35;padding-bottom:17px}.logo{width:58px;height:58px;object-fit:contain}.brand{font-size:20px;font-weight:900;letter-spacing:1px}.small{font-size:10px;letter-spacing:1.2px;color:#ffffffbd}
        .body{display:grid;grid-template-columns:1fr 180px;gap:25px;padding-top:24px}.photo{width:132px;height:160px;object-fit:cover;border:3px solid #ffffffb5;border-radius:12px;background:#ffffff20}
        .name{font-size:24px;font-weight:900;margin:12px 0}.label{font-size:9px;color:#ffffffad;letter-spacing:1px;text-transform:uppercase;margin-top:13px}.value{font-size:13px;font-weight:700;margin-top:4px}
        .qrwrap{align-self:center;background:#fff;padding:12px;border-radius:13px;text-align:center;color:#252535}.qr{width:150px;height:150px;display:grid;place-items:center}.qr img,.qr canvas{max-width:100%;height:auto!important}.qrnote{font-size:9px;color:#777;margin-top:8px}
        .footer{position:absolute;bottom:18px;left:28px;right:28px;display:flex;justify-content:space-between;color:#ffffffa8;font-size:9px;letter-spacing:.5px}
        .notice{max-width:760px;margin:0 auto 14px;padding:12px 15px;border-radius:10px;background:#fff2d9;color:#805b13}.notice.success{background:#e8f6ee;color:#17643b}.notice.error{background:#fdecec;color:#9b2424}
        @media(max-width:580px){.body{grid-template-columns:1fr 130px;gap:10px}.photo{width:100px;height:125px}.qr{width:110px;height:110px}.name{font-size:19px}.card{padding:18px;min-height:420px}.footer{left:18px;right:18px}}
        @media print{@page{size:A5 landscape;margin:8mm}body{background:#fff}.tools,.notice{display:none!important}.card{width:100%;margin:0;box-shadow:none;print-color-adjust:exact;-webkit-print-color-adjust:exact}}
    </style>
</head>
<body>
    <div class="tools">
        <a class="btn" href="{{ route($actor->isAdminCabang() ? 'dashboard.admin-cabang.ecard.index' : 'dashboard.admin-ranting.ecard.index') }}">← Kembali</a>
        <button class="btn" id="printButton" type="button" onclick="window.print()" {{ ($token && $actor->isAdminCabang()) ? 'disabled' : '' }}>Cetak E-Kartu</button>
    </div>

    @if(session('success'))<div class="notice success">{{ session('success') }}</div>@endif
    <div id="qrNotice" class="notice" @if($qrAvailable || ($token && $actor->isAdminCabang())) hidden @endif>
        @if(!$activeToken)
            QR belum diterbitkan. Minta Admin Cabang menerbitkan QR terlebih dahulu.
        @elseif(!$qrAvailable && !$token)
            QR belum tersimpan. Minta Admin Cabang menerbitkan ulang QR agar gambar dapat disimpan.
        @else
            QR sedang diproses. Jangan tutup halaman sampai penyimpanan selesai.
        @endif
    </div>

    <article class="card">
        <header class="head">
            @if($setting?->logo_path)
                <img class="logo" src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($setting->logo_path) }}" alt="Logo PSHT">
            @else
                <div class="logo" style="display:grid;place-items:center;font-size:28px;font-weight:900">SH</div>
            @endif
            <div><div class="brand">SH TERATE</div><div class="small">KARTU IDENTITAS SISWA · PSHT CABANG SLEMAN</div></div>
        </header>
        <section class="body">
            <div>
                <div style="display:flex;gap:15px;align-items:center">
                    @if($student->photo_path)
                        <img class="photo" src="{{ \Illuminate\Support\Facades\Storage::disk($student->photo_disk ?: config('filesystems.default'))->url($student->photo_path) }}" alt="Foto siswa">
                    @else
                        <div class="photo" style="display:grid;place-items:center;color:#fff9">FOTO</div>
                    @endif
                    <div>
                        <div class="small">NOMOR INDUK SISWA</div><div style="font-size:18px;font-weight:900">{{ $student->nis ?: '—' }}</div>
                        <div class="label">Nama Lengkap</div><div class="name">{{ $student->full_name }}</div>
                    </div>
                </div>
                <div class="label">Tingkatan</div><div class="value">{{ $student->currentLevel?->level_name ?? $student->currentLevel?->name ?? '—' }}</div>
                <div class="label">Wilayah</div><div class="value">{{ $student->organizationalUnit?->unit_name ?? '—' }}{{ $student->rayon ? ' · '.$student->rayon->rayon_name : '' }}</div>
                <div class="label">Periode Pendidikan</div><div class="value">{{ $student->academicPeriod?->period_name ?? '—' }}</div>
            </div>
            <div class="qrwrap"><div id="qrcode" class="qr">
                @if($qrImageUrl)<img src="{{ $qrImageUrl }}" alt="QR E-Kartu siswa">
                @elseif(!$token)<span style="font-size:11px;color:#777">QR belum tersedia</span>@endif
            </div><div class="qrnote">SCAN UNTUK ABSENSI KEGIATAN</div></div>
        </section>
        <footer class="footer"><span>SIMASHTER · PSHT CABANG SLEMAN</span><span>KARTU IDENTITAS DIGITAL</span></footer>
    </article>

    @if($token && $actor->isAdminCabang())
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" referrerpolicy="no-referrer"></script>
        <script>
            (() => {
                const token = @json($token);
                const uploadUrl = @json($qrStoreUrl);
                const imageBox = document.getElementById('qrcode');
                const notice = document.getElementById('qrNotice');
                const printButton = document.getElementById('printButton');

                function showError(message) {
                    notice.hidden = false;
                    notice.className = 'notice error';
                    notice.textContent = message;
                    printButton.disabled = true;
                }

                if (typeof QRCode === 'undefined') {
                    showError('Library QR tidak berhasil dimuat. Periksa koneksi internet lalu terbitkan ulang QR jika diperlukan.');
                    return;
                }

                new QRCode(imageBox, {
                    text: token,
                    width: 150,
                    height: 150,
                    colorDark: '#171923',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M
                });

                const waitForCanvas = () => new Promise((resolve, reject) => {
                    let attempts = 0;
                    const timer = setInterval(() => {
                        const canvas = imageBox.querySelector('canvas');
                        if (canvas) { clearInterval(timer); resolve(canvas); }
                        else if (++attempts > 40) { clearInterval(timer); reject(new Error('Gambar QR tidak berhasil dibuat.')); }
                    }, 100);
                });

                waitForCanvas().then(canvas => {
                    const image = canvas.toDataURL('image/png');
                    return fetch(uploadUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ token, image })
                    });
                }).then(async response => {
                    const payload = await response.json().catch(() => ({}));
                    if (!response.ok) throw new Error(payload.message || 'Gagal menyimpan QR ke Supabase Storage.');
                    notice.hidden = true;
                    printButton.disabled = false;
                }).catch(error => showError(error.message || 'Terjadi kesalahan saat menyimpan QR.'));
            })();
        </script>
    @endif
</body>
</html>
