@php
    if (!isset($pengaturan)) {
        $pengaturan = \App\Models\Pengaturan::first();
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekapitulasi Proposal LPPM</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; color: #1e293b; }
        h2 { text-align: center; font-size: 13px; margin-bottom: 2px; }
        h4 { text-align: center; font-size: 10px; color: #64748b; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e40af; color: white; padding: 6px 8px; text-align: left; font-size: 9px; }
        td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; font-size: 9px; }
        tr:nth-child(even) td { background: #f8fafc; }
        .badge { padding: 2px 6px; border-radius: 3px; font-size: 8px; font-weight: bold; }
        .status-disetujui { background:#dcfce7; color:#166534; }
        .status-ditolak { background:#fee2e2; color:#991b1b; }
        .status-diajukan { background:#dbeafe; color:#1e40af; }
        .status-draft { background:#f1f5f9; color:#475569; }
        .footer { position: fixed; bottom: 0; width: 100%; font-size: 8px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <table style="width: 100%; margin-bottom: 20px; border-bottom: 2px solid #1e40af; padding-bottom: 10px;">
        <tr>
            @if(isset($pengaturan) && $pengaturan->logo_b64)
                <td style="width: 50px; border: none; padding: 0; vertical-align: middle;">
                    <img src="{{ $pengaturan->logo_b64 }}" style="width: 45px; height: auto;" alt="Logo">
                </td>
            @endif
            <td style="border: none; padding: 0 10px; vertical-align: middle; text-align: left;">
                <h2 style="font-size: 14px; margin: 0; color: #1e40af; text-align: left;">REKAPITULASI PROPOSAL PENELITIAN & PENGABDIAN</h2>
                <div style="font-size: 9px; color: #64748b; margin-top: 3px;">
                    {{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }} {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }} — Dicetak: {{ now()->format('d F Y H:i') }}
                </div>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Judul Proposal</th>
                <th>Ketua</th>
                <th>Skema</th>
                <th>Jenis</th>
                <th>Tahun</th>
                <th>Total RAB (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proposals as $i => $prop)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $prop->kode_proposal }}</td>
                <td>{{ Str::limit($prop->judul, 60) }}</td>
                <td>{{ $prop->ketua->nama_lengkap ?? '-' }}</td>
                <td>{{ $prop->skema->nama_skema ?? '-' }}</td>
                <td>{{ $prop->skema->jenis_skema ?? '-' }}</td>
                <td>{{ $prop->tahun_usulan }}</td>
                <td>{{ number_format($prop->rab->sum('total'), 0, ',', '.') }}</td>
                <td><span class="badge status-{{ strtolower($prop->status) }}">{{ $prop->status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">{{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }} {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }} · Halaman {PAGE_NUM} dari {PAGE_COUNT}</div>
</body>
</html>
