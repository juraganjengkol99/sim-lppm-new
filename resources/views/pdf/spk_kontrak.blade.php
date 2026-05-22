@php
    if (!isset($pengaturan)) {
        $pengaturan = \App\Models\Pengaturan::first();
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Perjanjian Kerja</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12px; line-height: 1.6; color: #000; padding: 0 40px; }
        .header-table { width: 100%; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header-table td { border: none !important; }
        .title { text-align: center; font-weight: bold; font-size: 14px; text-decoration: underline; margin: 20px 0; text-transform: uppercase; }
        .subtitle { text-align: center; font-size: 11px; margin-bottom: 20px; }
        .section { margin-bottom: 15px; }
        .section-title { font-weight: bold; margin-bottom: 5px; }
        table.info { width: 100%; border: none; }
        table.info td { padding: 3px 5px; border: none !important; }
        table.info td:first-child { width: 160px; font-weight: bold; }
        table.info td:nth-child(2) { width: 10px; }
        .pasal { font-weight: bold; text-align: center; margin: 15px 0 5px; }
        .tanda-tangan { display: flex; justify-content: space-between; margin-top: 60px; }
        .ttd-box { text-align: center; width: 200px; }
        .ttd-space { height: 70px; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            @if(isset($pengaturan) && $pengaturan->logo_b64)
                <td style="width: 60px; vertical-align: middle; text-align: left; padding: 0;">
                    <img src="{{ $pengaturan->logo_b64 }}" style="width: 55px; height: auto;" alt="Logo">
                </td>
            @endif
            <td style="text-align: center; vertical-align: middle; padding: 0;">
                <h2 style="font-size: 14px; margin: 0; text-transform: uppercase; font-family: 'Times New Roman', serif; font-weight: bold;">{{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}</h2>
                <h3 style="font-size: 11px; margin: 2px 0 0; font-family: 'Times New Roman', serif; font-weight: bold;">LEMBAGA PENELITIAN DAN PENGABDIAN KEPADA MASYARAKAT (LPPM)</h3>
                <p style="margin: 3px 0 0; font-size: 8px; font-family: 'Times New Roman', serif; line-height: 1.3;">
                    {{ $pengaturan->alamat ?? 'Jl. Kampus No. 1' }}<br>
                    Telp. {{ $pengaturan->no_telp ?? '(021) 123-456' }} · Email: {{ $pengaturan->email_kontak ?? 'lppm@universitas-horizon.ac.id' }}
                </p>
            </td>
            @if(isset($pengaturan) && $pengaturan->logo_b64)
                <td style="width: 60px; padding: 0;"></td>
            @endif
        </tr>
    </table>


    <div class="title">Surat Perjanjian Kerja (SPK)</div>
    <div class="subtitle">Nomor: {{ $proposal->kode_proposal }}/SPK/LPPM/{{ date('Y') }}</div>

    <p>Pada hari ini, tanggal <strong>{{ now()->format('d') }}</strong> bulan <strong>{{ now()->locale('id')->monthName }}</strong> tahun <strong>{{ now()->year }}</strong>, yang bertandatangan di bawah ini:</p>

    <div class="section">
        <div class="section-title">Pihak Pertama (LPPM):</div>
        <table class="info">
            <tr><td>Nama</td><td>:</td><td>Ketua LPPM {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}</td></tr>
            <tr><td>Jabatan</td><td>:</td><td>Ketua Lembaga Penelitian dan Pengabdian kepada Masyarakat</td></tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Pihak Kedua (Peneliti/Pengabdi):</div>
        <table class="info">
            <tr><td>Nama</td><td>:</td><td>{{ $proposal->ketua->nama_lengkap ?? '-' }}</td></tr>
            <tr><td>NIDN</td><td>:</td><td>{{ $proposal->ketua->nidn ?? '-' }}</td></tr>
            <tr><td>Unit Kerja</td><td>:</td><td>{{ $proposal->ketua->unitKerja->nama_unit ?? '-' }}</td></tr>
        </table>
    </div>

    <div class="pasal">PASAL 1 — POKOK PERJANJIAN</div>
    <p>Pihak Pertama memberikan tugas kepada Pihak Kedua untuk melaksanakan kegiatan:</p>
    <table class="info">
        <tr><td>Judul</td><td>:</td><td><strong>{{ $proposal->judul }}</strong></td></tr>
        <tr><td>Skema</td><td>:</td><td>{{ $proposal->skema->nama_skema ?? '-' }} ({{ $proposal->skema->jenis_skema ?? '-' }})</td></tr>
        <tr><td>Tahun Pelaksanaan</td><td>:</td><td>{{ $proposal->tahun_pelaksanaan }}</td></tr>
        <tr><td>Lama Kegiatan</td><td>:</td><td>{{ $proposal->lama_kegiatan }} bulan</td></tr>
    </table>

    <div class="pasal">PASAL 2 — BIAYA DAN PEMBAYARAN</div>
    <p>Dana yang dialokasikan untuk kegiatan ini adalah sebesar <strong>Rp {{ number_format($proposal->rab->sum('total'), 0, ',', '.') }}</strong> ({{ 'terbilang' }}) yang akan dicairkan dalam dua termin sesuai ketentuan LPPM.</p>

    <div class="pasal">PASAL 3 — KEWAJIBAN PIHAK KEDUA</div>
    <p>Pihak Kedua berkewajiban untuk: (a) Melaksanakan kegiatan sesuai proposal; (b) Melaporkan kemajuan secara berkala melalui Sistem Informasi LPPM; (c) Menyerahkan Laporan Akhir dan luaran wajib pada akhir kegiatan.</p>

    <br><br>
    <p>Demikian Surat Perjanjian Kerja ini dibuat dalam rangkap dua dan ditandatangani oleh kedua belah pihak.</p>

    <table style="width:100%; margin-top:50px;">
        <tr>
            <td style="text-align:center; width:50%;">
                <p><strong>Pihak Pertama</strong><br>Ketua LPPM</p>
                <br><br><br>
                <p style="border-top:1px solid #000; display:inline-block; padding-top:3px;"><strong>...................................</strong></p>
            </td>
            <td style="text-align:center; width:50%;">
                <p><strong>Pihak Kedua</strong><br>Peneliti/Pengabdi</p>
                <br><br><br>
                <p style="border-top:1px solid #000; display:inline-block; padding-top:3px;"><strong>{{ $proposal->ketua->nama_lengkap ?? '.....................' }}</strong></p>
            </td>
        </tr>
    </table>
</body>
</html>
