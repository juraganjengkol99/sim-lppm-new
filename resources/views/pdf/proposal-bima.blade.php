@php
    if (!isset($pengaturan)) {
        $pengaturan = \App\Models\Pengaturan::first();
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Proposal - BIMA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
        }
        .header p {
            margin: 2px 0;
            font-size: 11px;
        }
        .text-center {
            text-align: center;
        }
        .fw-bold {
            font-weight: bold;
        }
        .mb-2 {
            margin-bottom: 10px;
        }
        .mb-3 {
            margin-bottom: 15px;
        }
        .section-title {
            background-color: #e9ecef;
            padding: 5px;
            font-weight: bold;
            font-size: 12px;
            margin-top: 15px;
            margin-bottom: 5px;
            border: 1px solid #ccc;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }
        th {
            background-color: #f8f9fa;
        }
        .table-borderless th, .table-borderless td {
            border: none;
            padding: 3px 5px;
        }
        .page-break {
            page-break-after: always;
        }
        .info-box {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 15px;
            text-align: center;
        }
        .text-danger {
            color: red;
        }
        p {
            text-align: justify;
        }
    </style>
</head>
<body>

    <table style="width: 100%; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 15px;">
        <tr>
            @if(isset($pengaturan) && $pengaturan->logo_b64)
                <td style="width: 50px; border: none; padding: 0; vertical-align: middle;">
                    <img src="{{ $pengaturan->logo_b64 }}" style="width: 45px; height: auto;" alt="Logo">
                </td>
            @endif
            <td style="border: none; padding: 0 10px; vertical-align: middle; text-align: left;">
                <h3 style="margin: 0; font-size: 12px; font-weight: bold; text-transform: uppercase;">{{ $pengaturan->nama_institusi ?? 'Universitas Horizon Indonesia' }}</h3>
                <p style="margin: 2px 0 0; font-size: 9px; color: #4b5563; line-height: 1.2;">Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)</p>
                <p style="margin: 2px 0 0; font-size: 8px; color: #6b7280; line-height: 1.2;">Dicetak melalui {{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}</p>
            </td>
            <td style="border: none; text-align: right; vertical-align: middle; font-size: 8px; color: #6b7280; width: 230px; padding: 0; line-height: 1.3;">
                <strong>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</strong><br>
                Portal BIMA (Simulasi Dokumen)<br>
                https://bima.kemdiktisaintek.go.id
            </td>
        </tr>
    </table>


    <div class="info-box text-danger fw-bold">
        PROTEKSI ISI PROPOSAL<br>
        <span style="font-weight: normal; font-size: 10px;">
            Dilarang menyalin, menyimpan, memperbanyak sebagian atau seluruh isi proposal ini dalam bentuk apapun 
            kecuali oleh pengusul dan pengelola administrasi penelitian dan pengabdian kepada masyarakat
        </span>
    </div>

    <h4 class="text-center mb-2">PROPOSAL PENELITIAN</h4>
    <p class="text-center mb-3">Rencana Pelaksanaan Penelitian: tahun {{ $proposal->tahun_pelaksanaan ?? date('Y') }} s.d. tahun {{ $proposal->tahun_pelaksanaan ?? date('Y') }}<br>
    NO. DOKUMEN: {{ $proposal->kode_proposal ?? 'PP-'.time() }}</p>

    <!-- 1. JUDUL PENELITIAN -->
    <div class="section-title">1. JUDUL PENELITIAN</div>
    <div class="fw-bold" style="font-size: 14px; margin-bottom: 10px; text-transform: uppercase;">
        {{ $proposal->judul }}
    </div>
    
    <table>
        <tr>
            <th width="30%">Bidang Fokus</th>
            <th width="30%">Tema</th>
            <th width="40%">Topik (jika ada)</th>
        </tr>
        <tr>
            <td>{{ $proposal->bidangFokus->nama_bidang ?? 'Transportasi' }}</td>
            <td>{{ $proposal->tema_penelitian ?? '-' }}</td>
            <td>{{ $proposal->topik_penelitian ?? '-' }}</td>
        </tr>
        <tr>
            <th>Prioritas Riset</th>
            <td colspan="2">{{ $proposal->ruang_lingkup ?? '-' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <th width="33%">Rumpun Ilmu Level 1</th>
            <th width="33%">Rumpun Ilmu Level 2</th>
            <th width="34%">Rumpun Ilmu Level 3</th>
        </tr>
        <tr>
            <td>ILMU TEKNIK</td>
            <td>TEKNIK ELEKTRO DAN INFORMATIKA</td>
            <td>Teknik Informatika</td>
        </tr>
    </table>

    <table>
        <tr>
            <th width="20%">Skema Penelitian</th>
            <th width="20%">Strata (Dasar/Terapan/Pengembangan)</th>
            <th width="20%">Nilai SBK</th>
            <th width="20%">Target Akhir TKT</th>
            <th width="20%">Lama Kegiatan</th>
        </tr>
        <tr>
            <td>{{ $proposal->skema->nama_skema ?? '-' }}</td>
            <td>Riset Dasar</td>
            <td>{{ number_format($proposal->rab->sum('total') ?? 50000000, 0, ',', '.') }}</td>
            <td>{{ $proposal->target_tkt ?? '-' }}</td>
            <td>{{ $proposal->lama_kegiatan ?? 1 }} Tahun</td>
        </tr>
    </table>

    <!-- 2. IDENTITAS PENGUSUL -->
    <div class="section-title">2. IDENTITAS PENGUSUL</div>
    <table>
        <tr>
            <th width="20%">Nama, Peran</th>
            <th width="15%">Jenis</th>
            <th width="25%">Program Studi/Bagian</th>
            <th width="30%">Bidang Tugas</th>
            <th width="10%">ID Sinta</th>
        </tr>
        <!-- Ketua -->
        <tr>
            <td>
                <span class="fw-bold">{{ strtoupper($proposal->ketua->nama_lengkap ?? 'Ketua') }}</span><br>
                NIDN: {{ $proposal->ketua->nidn ?? '-' }}<br>
                Ketua Pengusul
            </td>
            <td>Dosen</td>
            <td>
                {{ $pengaturan->nama_institusi ?? 'Universitas Horizon Indonesia' }}<br>
                {{ $proposal->ketua->unitKerja->nama_unit ?? '-' }}
            </td>
            <td>
                Bertanggung jawab penuh dalam perencanaan, pengelolaan, dan pengendalian seluruh kegiatan penelitian.
            </td>
            <td>{{ $proposal->sinta_id_ketua ?? '-' }}</td>
        </tr>
        <!-- Anggota Dosen -->
        @foreach($proposal->anggotaDosen as $anggota)
        <tr>
            <td>
                <span class="fw-bold">{{ strtoupper($anggota->dosen->nama_lengkap ?? 'Anggota') }}</span><br>
                NIDN: {{ $anggota->dosen->nidn ?? '-' }}<br>
                {{ $anggota->peran ?? 'Anggota' }}
            </td>
            <td>Dosen</td>
            <td>
                {{ $pengaturan->nama_institusi ?? 'Universitas Horizon Indonesia' }}<br>
                {{ $anggota->dosen->unitKerja->nama_unit ?? '-' }}
            </td>
            <td>{{ $anggota->tugas ?? '-' }}</td>
            <td>{{ $anggota->dosen->sinta_id ?? '-' }}</td>
        </tr>
        @endforeach
        <!-- Anggota Mahasiswa -->
        @foreach($proposal->anggotaNonDosen as $mahasiswa)
        <tr>
            <td>
                <span class="fw-bold">{{ strtoupper($mahasiswa->nama_lengkap ?? 'Mahasiswa') }}</span><br>
                NIM: {{ $mahasiswa->nomor_identitas ?? '-' }}<br>
                Anggota
            </td>
            <td>Mahasiswa</td>
            <td>{{ strtoupper($pengaturan->nama_institusi ?? 'HORIZON UNIVERSITY INDONESIA') }}</td>
            <td>{{ $mahasiswa->tugas ?? '-' }}</td>
            <td>-</td>
        </tr>
        @endforeach
    </table>

    <!-- 3. MITRA KERJASAMA PENELITIAN -->
    <div class="section-title">3. MITRA KERJASAMA PENELITIAN (Jika Ada)</div>
    <p style="font-size: 10px; margin-top: 0;">Pelaksanaan penelitian dapat melibatkan mitra kerjasama yaitu mitra kerjasama dalam melaksanakan penelitian, mitra sebagai calon pengguna hasil penelitian, atau mitra investor</p>
    <table>
        <tr>
            <th width="50%">Nama Mitra</th>
            <th width="50%">Dana</th>
        </tr>
        @forelse($proposal->mitra as $mitra)
        <tr>
            <td>{{ $mitra->nama_mitra }}</td>
            <td>Rp {{ number_format($mitra->dana_kontribusi, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="2" class="text-center text-muted">Tidak ada mitra</td>
        </tr>
        @endforelse
    </table>

    <!-- 4. LUARAN DAN TARGET CAPAIAN -->
    <div class="section-title">4. LUARAN DAN TARGET CAPAIAN</div>
    <p style="font-size: 10px; margin-top: 0;">Luaran Wajib</p>
    <table>
        <tr>
            <th width="10%">Tahun</th>
            <th width="20%">Luaran</th>
            <th width="25%">Kategori Luaran</th>
            <th width="15%">Jenis Luaran</th>
            <th width="15%">Status target capaian</th>
            <th width="15%">Keterangan</th>
        </tr>
        @forelse($proposal->luaran as $luaran)
        <tr>
            <td class="text-center">{{ $luaran->tahun_target ?? 1 }}</td>
            <td>{{ $luaran->jenis_luaran }}</td>
            <td>{{ $luaran->kategori_luaran ?? '-' }}</td>
            <td>{{ $luaran->jenis_luaran }}</td>
            <td>{{ $luaran->status_target }}</td>
            <td>{{ $luaran->keterangan ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data luaran</td>
        </tr>
        @endforelse
    </table>

    <!-- 5. BIDANG STRATEGIS -->
    <div class="section-title">5. BIDANG STRATEGIS</div>
    <table>
        <tr>
            <th width="30%">8 Bidang Strategis</th>
            <th width="30%">Rumusan Masalah</th>
            <th width="40%">Uraian</th>
        </tr>
        <tr>
            <td>8. Hilirisasi & Industrialisasi</td>
            <td>{{ $proposal->substansi->rumusan_masalah ?? '8.5 Transformasi Digital dan AI Belum Dimanfaatkan sebagai Enabler Hilirisasi' }}</td>
            <td>{{ $proposal->substansi->tujuan_penelitian ?? 'Uraian pengembangan sistem pada area terbatas.' }}</td>
        </tr>
    </table>

    <div class="page-break"></div>

    <!-- 6. ANGGARAN -->
    <div class="section-title">6. ANGGARAN</div>
    <p style="font-size: 10px; margin-top: 0;">Rencana Anggaran Biaya penelitian mengacu pada PMK dan buku Panduan Penelitian dan Pengabdian kepada Masyarakat yang berlaku.</p>
    
    @php
        $totalDana = $proposal->rab->sum('total') ?? 0;
    @endphp
    
    <div class="fw-bold mb-2">Total RAB {{ $proposal->lama_kegiatan ?? 1 }} Tahun Rp {{ number_format($totalDana, 2, ',', '.') }}</div>
    <div class="fw-bold mb-2">Tahun 1 Total Rp {{ number_format($totalDana, 2, ',', '.') }}</div>

    <table>
        <tr>
            <th>Kelompok</th>
            <th>Komponen</th>
            <th>Item</th>
            <th>Satuan</th>
            <th>Vol.</th>
            <th>Biaya Satuan</th>
            <th>Total</th>
        </tr>
        @forelse($proposal->rab as $rab)
        <tr>
            <td>{{ $rab->kelompok ?? '-' }}</td>
            <td>{{ $rab->komponen ?? '-' }}</td>
            <td>{{ $rab->item }}</td>
            <td class="text-center">{{ $rab->satuan }}</td>
            <td class="text-center">{{ $rab->volume }}</td>
            <td align="right">{{ number_format($rab->harga_satuan, 0, ',', '.') }}</td>
            <td align="right">{{ number_format($rab->total, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Tidak ada data anggaran</td>
        </tr>
        @endforelse
    </table>

    <div class="page-break"></div>

    <!-- 7. ISIAN SUBSTANSI PROPOSAL -->
    <div class="fw-bold mb-3" style="font-size: 14px; text-align: center;">Isian Substansi Proposal</div>
    <div class="fw-bold mb-3 text-center" style="font-size: 12px; text-transform: uppercase;">
        SKEMA {{ $proposal->skema->nama_skema ?? 'PENELITIAN DASAR' }}
    </div>

    <div class="fw-bold">A. JUDUL</div>
    <p>{{ $proposal->judul }}</p>

    <div class="fw-bold mt-3">B. RINGKASAN</div>
    <p>{{ $proposal->substansi->uraian_kegiatan ?? '-' }}</p>

    <div class="fw-bold mt-3">C. KATA KUNCI</div>
    <p>{{ $proposal->tema_penelitian ?? 'Kata kunci' }}</p>

    <div class="fw-bold mt-3">D. PENDAHULUAN</div>
    <div class="fw-bold" style="font-size: 10px;">D.1. LATAR BELAKANG DAN RUMUSAN MASALAH</div>
    <p>{!! nl2br(e($proposal->substansi->rumusan_masalah ?? '-')) !!}</p>
    
    <div class="fw-bold mt-2" style="font-size: 10px;">D.2. PENDEKATAN PEMECAHAN MASALAH</div>
    <p>{!! nl2br(e($proposal->substansi->metode_penelitian ?? '-')) !!}</p>
    
    <div class="fw-bold mt-2" style="font-size: 10px;">D.3. STATE OF THE ART DAN KEBARUAN</div>
    <p>{!! nl2br(e($proposal->substansi->state_of_art ?? '-')) !!}</p>

    <div class="fw-bold mt-3">E. METODE</div>
    <p>{!! nl2br(e($proposal->substansi->metode_penelitian ?? '-')) !!}</p>
    
    <div class="fw-bold mt-3">F. HASIL YANG DIHARAPKAN</div>
    <p>{!! nl2br(e($proposal->substansi->dampak_penelitian ?? '-')) !!}</p>

    <div class="fw-bold mt-3">G. DAFTAR PUSTAKA</div>
    <p>{!! nl2br(e($proposal->substansi->tinjauan_pustaka ?? '-')) !!}</p>

    <div class="page-break"></div>

    <!-- PERSETUJUAN PENGUSUL -->
    <div class="section-title">PERSETUJUAN PENGUSUL</div>
    <table class="table-borderless">
        <tr>
            <td width="30%">Tanggal Pengiriman</td>
            <td>: {{ $proposal->tanggal_submit ? $proposal->tanggal_submit->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Persetujuan</td>
            <td>: {{ $proposal->updated_at ? $proposal->updated_at->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <td>Nama Pimpinan Pemberi Persetujuan</td>
            <td>: {{ $proposal->ketua->unitKerja->pimpinan_nama ?? 'DEDIH' }}</td>
        </tr>
        <tr>
            <td>Sebutan Jabatan Unit</td>
            <td>: Koordinator Penelitian / Kepala LPPM</td>
        </tr>
        <tr>
            <td>Nama Unit Lembaga Pengusul</td>
            <td>: {{ $pengaturan->nama_institusi ?? 'Universitas Horizon Indonesia' }}</td>
        </tr>
    </table>

    <div class="fw-bold mt-3">Disetujui LPPM :</div>
    <table>
        <tr>
            <th width="40%">Komponen Administrasi</th>
            <th width="60%">Kesesuaian</th>
        </tr>
        <tr>
            <td>Kesesuaian Isi Per Bagian</td>
            <td>Sesuai</td>
        </tr>
        <tr>
            <td>Jumlah Kata Per Bagian</td>
            <td>Sesuai</td>
        </tr>
        <tr>
            <td>Model Penulisan Sitasi dan Penulisan Daftar Pustaka</td>
            <td>Sesuai</td>
        </tr>
    </table>

    <div class="mt-2">
        <span class="fw-bold">Komentar:</span> 
        sudah dilakukan pengecekan dan siap untuk diajukan proses berikutnya
    </div>

</body>
</html>
