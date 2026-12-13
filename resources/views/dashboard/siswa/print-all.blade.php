<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Seluruh Siswa | SIMASHTER</title>
    <style>
        @page { size: A4 landscape; margin: 12mm 10mm 13mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #171717; background: #e9e9e9; font: 10px/1.35 Arial, Helvetica, sans-serif; }
        .toolbar { position: sticky; top: 0; z-index: 5; display:flex; justify-content:center; gap:10px; padding:12px; background:#171b24; }
        .toolbar button { border:0; border-radius:7px; padding:10px 18px; font-weight:700; cursor:pointer; }
        .toolbar .print { background:#f4c430; color:#171717; }
        .toolbar .close { background:#343b49; color:#fff; }
        .paper { width:297mm; min-height:210mm; margin:16px auto; padding:12mm 10mm 13mm; background:#fff; box-shadow:0 3px 18px #0002; }
        .letterhead { width:100%; height:auto; display:block; margin:0 0 8mm; }
        h1 { text-align:center; margin:0; color:#8b6b08; font-size:19px; letter-spacing:.3px; }
        .subtitle { text-align:center; margin:2px 0 6mm; font-size:13px; font-weight:700; }
        .meta { display:flex; justify-content:space-between; gap:12px; margin:0 0 4mm; font-size:9px; }
        table { width:100%; border-collapse:collapse; table-layout:fixed; }
        thead { display:table-header-group; }
        tr { page-break-inside:avoid; break-inside:avoid; }
        th, td { border:1px solid #555; padding:5px 5px; text-align:left; vertical-align:middle; overflow-wrap:anywhere; }
        th { background:#eee; text-align:center; font-size:8.5px; text-transform:uppercase; }
        td { font-size:8.5px; }
        td.center { text-align:center; }
        .no { width:7mm; }.nis { width:29mm; }.name { width:43mm; }.unit { width:35mm; }.rayon { width:30mm; }.level { width:20mm; }.period { width:22mm; }.status { width:18mm; }
        .footer { margin-top:7mm; text-align:center; font-size:8px; color:#444; }
        .empty { text-align:center; padding:18px; }
        @media screen { .paper { min-height:210mm; } }
        @media print {
            body { background:#fff; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .toolbar { display:none !important; }
            .paper { width:auto; min-height:0; margin:0; padding:0; box-shadow:none; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="print" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        <button class="close" type="button" onclick="window.close()">Tutup Preview</button>
    </div>
    <main class="paper">
        <img class="letterhead" src="{{ asset('images/Kop Surat PSHT.png') }}" alt="Kop Surat PSHT">
        <h1>DAFTAR DATA SISWA</h1>
        <div class="subtitle">PSHT CABANG KABUPATEN SLEMAN</div>
        <div class="meta">
            <span>SIMASHTER · Sistem Informasi Manajemen SH Terate</span>
            <span>Jumlah data: {{ number_format($students->count()) }} siswa</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th class="no">No.</th>
                    <th class="name">Nama Siswa</th>
                    <th class="nis">NIS</th>
                    <th class="unit">Ranting / Komisariat</th>
                    <th class="rayon">Rayon</th>
                    <th class="level">Tingkatan</th>
                    <th class="period">Periode Akademik</th>
                    <th class="status">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $index => $student)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $student->full_name ?? '-' }}</td>
                        <td>{{ $student->nis ?? '-' }}</td>
                        <td>{{ $student->organizationalUnit?->unit_name ?? '-' }}</td>
                        <td>{{ $student->rayon?->rayon_name ?? '-' }}</td>
                        <td>{{ $student->currentLevel?->level_name ?? '-' }}</td>
                        <td>{{ $student->academicPeriod?->period_name ?? '-' }}</td>
                        <td class="center">{{ $student->status === 'active' ? 'Aktif' : ($student->status === 'pending' ? 'Pending' : ucfirst($student->status ?? '-')) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">Tidak ada data siswa yang ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="footer">Copyright © SIMASHTER · PSHT Cabang Sleman {{ date('Y') }}</div>
    </main>
    <script>
        // Preview dibuka dahulu; pengguna dapat memilih Cetak / Simpan PDF.
    </script>
</body>
</html>
