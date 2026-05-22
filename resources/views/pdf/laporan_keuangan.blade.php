@php
    if (!isset($pengaturan)) {
        $pengaturan = \App\Models\Pengaturan::first();
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan LPPM</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; color: #333; margin: 0; padding: 0; }
        .header-table { width: 100%; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 30px; }
        .header-table td { border: none !important; }
        .title { text-align: center; font-size: 14px; font-weight: bold; margin-bottom: 20px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f2f2f2; border: 1px solid #000; padding: 8px; text-align: left; font-size: 9px; text-transform: uppercase; }
        td { border: 1px solid #000; padding: 8px; vertical-align: top; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .footer { position: fixed; bottom: 20px; width: 100%; font-size: 8px; text-align: center; color: #777; }
        .total-row { background-color: #f9f9f9; font-weight: bold; }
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
                <h2 style="font-size: 14px; margin: 0; text-transform: uppercase; font-family: Arial, sans-serif; font-weight: bold;">{{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}</h2>
                <h3 style="font-size: 11px; margin: 2px 0 0; font-family: Arial, sans-serif; font-weight: bold; color: #555;">LEMBAGA PENELITIAN DAN PENGABDIAN KEPADA MASYARAKAT (LPPM)</h3>
                <p style="margin: 3px 0 0; font-size: 8px; font-family: Arial, sans-serif; line-height: 1.3; color: #666;">
                    {{ $pengaturan->alamat ?? '' }} | Telp: {{ $pengaturan->no_telp ?? '' }}
                </p>
            </td>
            @if(isset($pengaturan) && $pengaturan->logo_b64)
                <td style="width: 60px; padding: 0;"></td>
            @endif
        </tr>
    </table>


    <div class="title">LAPORAN REALISASI PENCAIRAN DANA HIBAH</div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="80">Tanggal</th>
                <th>Judul Proposal & Skema</th>
                <th>Ketua & Unit Kerja</th>
                <th width="60" class="text-center">Termin</th>
                <th width="100" class="text-right">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($pencairan as $i => $row)
            @php $total += $row->jumlah; @endphp
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                <td>
                    <strong>{{ $row->proposal->judul }}</strong><br>
                    <small>Skema: {{ $row->proposal->skema->nama_skema ?? '-' }}</small>
                </td>
                <td>
                    {{ $row->proposal->ketua->nama_lengkap ?? '-' }}<br>
                    <small>{{ $row->proposal->ketua->unitKerja->nama_unit ?? '-' }}</small>
                </td>
                <td class="text-center">Termin {{ $row->termin }}</td>
                <td class="text-right">{{ number_format($row->jumlah, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 40px;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; width: 60%;"></td>
                <td style="border: none; width: 40%; text-align: center;">
                    <p>Dicetak pada: {{ date('d F Y H:i') }}</p>
                    <br><br><br>
                    <p><strong>Bagian Keuangan LPPM</strong></p>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Halaman {PAGE_NUM} dari {PAGE_COUNT} — Dicetak melalui {{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}
    </div>
</body>
</html>
