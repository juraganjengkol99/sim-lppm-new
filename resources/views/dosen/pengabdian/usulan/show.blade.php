@extends('layouts.admin')

@section('title', 'Detail Usulan Pengabdian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dosen.pengabdian.usulan.index') }}">Usulan Proposal</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/docx_emulation.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-4 pb-0">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold mb-1" style="color:#1e293b;">{{ $proposal->judul }}</h4>
                        @php
                            $badge = 'secondary';
                            if ($proposal->status == 'DRAFT') $badge = 'warning text-dark';
                            if ($proposal->status == 'DIAJUKAN') $badge = 'info text-dark';
                            if ($proposal->status == 'DISETUJUI') $badge = 'success';
                            if ($proposal->status == 'DITOLAK') $badge = 'danger';
                        @endphp
                        <span class="badge bg-{{ $badge }}"><i class="bi bi-journal-text me-1"></i> STATUS: {{ $proposal->status }}</span>
                        <span class="text-muted ms-2" style="font-size:.85rem;">Kode: {{ $proposal->kode_proposal }}</span>
                    </div>
                    <div>
                        <a href="{{ route('dosen.pengabdian.usulan.index') }}" class="btn btn-outline-secondary" style="border-radius:8px;">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <!-- WIZARD TABS (READ ONLY) -->
                <ul class="nav nav-tabs border-0" id="proposalTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold px-4 py-3" id="identitas-tab" data-bs-toggle="tab" data-bs-target="#identitas" type="button" role="tab" style="color:#3b82f6;border-top-left-radius:12px;border-top-right-radius:12px;">
                            <i class="bi bi-card-text me-1"></i> 1. Identitas Usulan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="anggota-tab" data-bs-toggle="tab" data-bs-target="#anggota" type="button" role="tab">
                            <i class="bi bi-people me-1"></i> 2. Anggota Peneliti
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="substansi-tab" data-bs-toggle="tab" data-bs-target="#substansi" type="button" role="tab">
                            <i class="bi bi-file-earmark-richtext me-1"></i> 3. Substansi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="luaran-tab" data-bs-toggle="tab" data-bs-target="#luaran" type="button" role="tab">
                            <i class="bi bi-journal-check me-1"></i> 4. Target Luaran
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="rab-tab" data-bs-toggle="tab" data-bs-target="#rab" type="button" role="tab">
                            <i class="bi bi-cash-stack me-1"></i> 5. RAB
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="berkas-tab" data-bs-toggle="tab" data-bs-target="#berkas" type="button" role="tab">
                            <i class="bi bi-paperclip me-1"></i> 6. Dokumen Pendukung
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat" type="button" role="tab">
                            <i class="bi bi-clock-history me-1"></i> 7. Riwayat & SLA
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-4 bg-light" style="border-bottom-left-radius:12px;border-bottom-right-radius:12px;">
                <div class="tab-content" id="proposalTabsContent">
                    
                    <!-- TAB 1: IDENTITAS -->
                    <div class="tab-pane fade show active" id="identitas" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Judul Proposal Pengabdian</label>
                                    <div class="p-3 bg-light border rounded">{{ $proposal->judul }}</div>
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Skema Pengabdian</label>
                                        <div class="p-2 border-bottom">{{ $proposal->skema->nama_skema ?? '-' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Pendanaan</label>
                                        <div class="p-2 border-bottom">{{ $proposal->tahunAnggaran->tahun ?? '-' }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Ruang Lingkup</label>
                                        <div class="p-2 border-bottom">{{ $proposal->ruang_lingkup }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Thn Usulan</label>
                                        <div class="p-2 border-bottom">{{ $proposal->tahun_usulan }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Thn Pelaksanaan</label>
                                        <div class="p-2 border-bottom">{{ $proposal->tahun_pelaksanaan }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Lama (Thn)</label>
                                        <div class="p-2 border-bottom">{{ $proposal->lama_kegiatan }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: ANGGOTA -->
                    <div class="tab-pane fade" id="anggota" role="tabpanel">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-person-badge me-2"></i>Tim Peneliti (Dosen)</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" style="font-size:.9rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4">Nama Dosen</th>
                                                <th>NIDN</th>
                                                <th>Peran</th>
                                                <th>Tugas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="ps-4 fw-bold">{{ $proposal->ketua->nama_lengkap }}</td>
                                                <td>{{ $proposal->ketua->nidn }}</td>
                                                <td><span class="badge bg-primary">KETUA PENGUSUL</span></td>
                                                <td>Mengkoordinasikan pengabdian</td>
                                            </tr>
                                            @foreach($proposal->anggotaDosen as $anggota)
                                            <tr>
                                                <td class="ps-4">{{ $anggota->dosen->nama_lengkap }}</td>
                                                <td>{{ $anggota->dosen->nidn }}</td>
                                                <td><span class="badge bg-secondary">{{ $anggota->peran }}</span></td>
                                                <td>{{ $anggota->tugas ?: '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="mb-0 fw-bold text-success"><i class="bi bi-mortarboard me-2"></i>Tim Asisten (Mahasiswa)</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" style="font-size:.9rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4">Nama Mahasiswa</th>
                                                <th>NIM</th>
                                                <th>Peran</th>
                                                <th>Tugas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($proposal->anggotaNonDosen as $nonDosen)
                                            <tr>
                                                <td class="ps-4">{{ $nonDosen->nama_lengkap }}</td>
                                                <td>{{ $nonDosen->nim_nik }}</td>
                                                <td>{{ $nonDosen->peran }}</td>
                                                <td>{{ $nonDosen->tugas ?: '-' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-3">Belum ada mahasiswa yang dilibatkan.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 3: SUBSTANSI -->
                    <div class="tab-pane fade" id="substansi" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-file-earmark-richtext me-2"></i>Substansi Usulan</h6>
                                <div class="btn-group btn-group-sm shadow-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary active" id="btn-view-docx" onclick="switchView('docx')"><i class="bi bi-file-earmark-word-fill me-1"></i> Mode Word (DOCX)</button>
                                    <button type="button" class="btn btn-outline-primary" id="btn-view-default" onclick="switchView('default')"><i class="bi bi-grid-1x2 me-1"></i> Mode Sistem</button>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                @if($proposal->substansi)
                                
                                @php
                                    if (!function_exists('formatDocxContent')) {
                                        function formatDocxContent($content) {
                                            if (empty($content)) return '<p class="text-muted fst-italic no-indent">Belum diisi.</p>';
                                            if ($content !== strip_tags($content)) {
                                                return $content; // already rich HTML from CKEditor
                                            }
                                            $escaped = e($content);
                                            $paragraphs = explode("\n", $escaped);
                                            $html = '';
                                            foreach ($paragraphs as $para) {
                                                $trimmed = trim($para);
                                                if ($trimmed !== '') {
                                                    $html .= '<p>' . $trimmed . '</p>';
                                                }
                                            }
                                            return $html ?: '<p class="text-muted fst-italic no-indent">Belum diisi.</p>';
                                        }
                                    }
                                @endphp

                                <!-- Simulated DOCX Document Workspace -->
                                <div id="docx-substansi-view" class="docx-workspace mb-3">
                                    <div class="docx-paper">
                                        <!-- Word Header -->
                                        <div class="docx-header-sim d-flex justify-content-between">
                                            <span>PROPOSAL PENGABDIAN BIMA - LPPM</span>
                                            <span>KODE: {{ $proposal->kode_proposal ?? '-' }}</span>
                                        </div>
                                        
                                        <!-- Document Title -->
                                        <div class="text-center mb-5">
                                            <h5 class="fw-bold mb-1" style="font-family: Arial, sans-serif !important; font-size: 14pt !important; color: #000000 !important; text-transform: uppercase;">SUBSTANSI PROPOSAL PENGABDIAN</h5>
                                            <p class="text-muted small mb-0" style="font-family: Arial, sans-serif !important; font-size: 10pt !important;">Skema: {{ $proposal->skema->nama_skema ?? '-' }}</p>
                                        </div>
                                        
                                        <div class="docx-content">
                                            <!-- Section A -->
                                            <div class="mb-4">
                                                <h2>A. LATAR BELAKANG & RUMUSAN MASALAH</h2>
                                                <div>{!! formatDocxContent($proposal->substansi->rumusan_masalah ?? '') !!}</div>
                                            </div>

                                            <!-- Section B -->
                                            <div class="mb-4">
                                                <h2>B. TUJUAN PENGABDIAN</h2>
                                                <div>{!! formatDocxContent($proposal->substansi->tujuan_penelitian ?? '') !!}</div>
                                            </div>

                                            <!-- Section C -->
                                            <div class="mb-4">
                                                <h2>C. TINJAUAN PUSTAKA & STATE OF THE ART</h2>
                                                <div>{!! formatDocxContent($proposal->substansi->tinjauan_pustaka ?? '') !!}</div>
                                            </div>

                                            <!-- Section D -->
                                            <div class="mb-4">
                                                <h2>D. METODE PELAKSANAAN</h2>
                                                <div>{!! formatDocxContent($proposal->substansi->metode_penelitian ?? '') !!}</div>
                                            </div>

                                            <!-- Section E -->
                                            <div class="mb-4">
                                                <h2>E. JADWAL & URAIAN KEGIATAN</h2>
                                                <div>{!! formatDocxContent($proposal->substansi->uraian_kegiatan ?? '') !!}</div>
                                            </div>
                                        </div>

                                        <!-- Word Footer -->
                                        <div class="docx-footer-sim d-flex justify-content-between">
                                            <span>{{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }} - LPPM</span>
                                            <span>Halaman 1</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Default Bootstrap Cards/Boxes View -->
                                <div id="default-substansi-view" style="display: none;">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="color:#475569;">Latar Belakang & Rumusan Masalah</label>
                                        <div class="p-3 bg-white border rounded shadow-sm" style="white-space: pre-wrap;">{{ $proposal->substansi->rumusan_masalah }}</div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="color:#475569;">Tujuan Penelitian</label>
                                        <div class="p-3 bg-white border rounded shadow-sm" style="white-space: pre-wrap;">{{ $proposal->substansi->tujuan_penelitian }}</div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="color:#475569;">Tinjauan Pustaka & State of the Art</label>
                                        <div class="p-3 bg-white border rounded shadow-sm" style="white-space: pre-wrap;">{{ $proposal->substansi->tinjauan_pustaka }}</div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="color:#475569;">Metode Pelaksanaan</label>
                                        <div class="p-3 bg-white border rounded shadow-sm" style="white-space: pre-wrap;">{{ $proposal->substansi->metode_penelitian }}</div>
                                    </div>
                                    <div>
                                        <label class="form-label fw-bold" style="color:#475569;">Jadwal / Uraian Kegiatan</label>
                                        <div class="p-3 bg-white border rounded shadow-sm" style="white-space: pre-wrap;">{{ $proposal->substansi->uraian_kegiatan }}</div>
                                    </div>
                                </div>
                                
                                @else
                                <div class="alert alert-warning mb-0">Substansi belum diisi.</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- TAB 4: LUARAN -->
                    <div class="tab-pane fade" id="luaran" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-journal-check me-2"></i>Target Luaran Pengabdian</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" style="font-size:.9rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4">Target Luaran</th>
                                                <th class="text-center" width="100">Tahun Ke</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($proposal->luaran as $luaran)
                                            <tr>
                                                <td class="ps-4 fw-bold">{{ $luaran->target }}</td>
                                                <td class="text-center">{{ $luaran->tahun_ke }}</td>
                                                <td>{{ $luaran->keterangan ?: '-' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="3" class="text-center text-muted py-3">Belum ada target luaran.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 5: RAB -->
                    <div class="tab-pane fade" id="rab" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-cash-stack me-2"></i>Rincian Anggaran Biaya (RAB)</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0" style="font-size:.9rem;">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th>Kelompok</th>
                                                <th>Komponen & Item</th>
                                                <th>Vol</th>
                                                <th>Satuan</th>
                                                <th>Harga Satuan (Rp)</th>
                                                <th>Total (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $grandTotal = 0; @endphp
                                            @forelse($proposal->rab as $rab)
                                                @php $grandTotal += $rab->total; @endphp
                                            <tr>
                                                <td class="text-center"><span class="badge bg-secondary">{{ $rab->kelompok }}</span></td>
                                                <td>
                                                    <div class="fw-bold">{{ $rab->komponen }}</div>
                                                    <div class="text-muted" style="font-size:.8rem;">{{ $rab->item }}</div>
                                                </td>
                                                <td class="text-center">{{ $rab->volume }}</td>
                                                <td class="text-center">{{ $rab->satuan }}</td>
                                                <td class="text-end">{{ number_format($rab->harga_satuan, 0, ',', '.') }}</td>
                                                <td class="text-end fw-bold text-success">{{ number_format($rab->total, 0, ',', '.') }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-3">Belum ada item anggaran.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                        <tfoot class="table-light fw-bold text-end">
                                            <tr>
                                                <td colspan="5">GRAND TOTAL (Rp)</td>
                                                <td class="text-primary fs-6">{{ number_format($grandTotal, 0, ',', '.') }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 6: BERKAS -->
                    <div class="tab-pane fade" id="berkas" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-paperclip me-2"></i>Dokumen Pendukung</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" style="font-size:.9rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4">Jenis Dokumen</th>
                                                <th>Nama File</th>
                                                <th class="text-center" width="100">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $doc = $proposal->dokumen->where('jenis_dokumen', 'PROPOSAL_LENGKAP')->first();
                                            @endphp
                                            <tr>
                                                <td class="ps-4 fw-bold">Proposal Lengkap</td>
                                                <td>
                                                    @if($doc)
                                                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-decoration-none fw-bold text-primary">
                                                            <i class="bi bi-file-earmark-pdf text-danger me-1"></i> Buka Dokumen Proposal
                                                        </a>
                                                    @else
                                                        <span class="text-muted fst-italic">Belum diunggah</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($doc)
                                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> ADA</span>
                                                    @else
                                                        <span class="badge bg-danger"><i class="bi bi-x-circle"></i> KOSONG</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 7: RIWAYAT & SLA TIMELINE -->
                    <div class="tab-pane fade" id="riwayat" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <h5 class="fw-bold mb-1" style="color:#1e293b;">Riwayat Proses & SLA</h5>
                                        <p class="text-muted mb-0" style="font-size:.85rem;">Pelacakan durasi pengerjaan, persetujuan, dan tinjauan usulan proposal.</p>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-light text-dark p-2 border" style="font-size:0.85rem; border-radius: 8px;">
                                            <i class="bi bi-calendar-event text-primary me-1"></i> Mulai Usulan: {{ $proposal->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4 bg-white">
                                <div class="position-relative" style="padding-left: 20px; border-left: 2px solid #e2e8f0; margin-left: 15px;">
                                    @php
                                        $rawLogs = $proposal->logStatus ?? collect();
                                        $reconstructedLogs = collect();

                                        // Ensure DRAFT exists
                                        $draftLog = $rawLogs->first(fn($l) => $l->status_baru == 'DRAFT');
                                        if (!$draftLog) {
                                            $reconstructedLogs->push((object)[
                                                'status_lama' => null,
                                                'status_baru' => 'DRAFT',
                                                'created_at' => $proposal->created_at,
                                                'keterangan' => 'Draft usulan proposal berhasil dibuat.',
                                                'pengguna' => $proposal->ketua->pengguna ?? null
                                            ]);
                                        }

                                        // Ensure DIAJUKAN exists if submit date is present
                                        $diajukanLog = $rawLogs->first(fn($l) => $l->status_baru == 'DIAJUKAN');
                                        if (!$diajukanLog && $proposal->tanggal_submit) {
                                            $reconstructedLogs->push((object)[
                                                'status_lama' => 'DRAFT',
                                                'status_baru' => 'DIAJUKAN',
                                                'created_at' => $proposal->tanggal_submit,
                                                'keterangan' => 'Proposal diajukan oleh Ketua Pengusul.',
                                                'pengguna' => $proposal->ketua->pengguna ?? null
                                            ]);
                                        }

                                        // Ensure DIREVIEW exists if status >= DIREVIEW
                                        $direviewLog = $rawLogs->first(fn($l) => $l->status_baru == 'DIREVIEW');
                                        if (!$direviewLog && in_array($proposal->status, ['DIREVIEW', 'DISETUJUI', 'DITOLAK', 'DIKEMBALIKAN'])) {
                                            $penugasan = $proposal->reviewerPenugasan->first();
                                            if ($penugasan) {
                                                $reconstructedLogs->push((object)[
                                                    'status_lama' => 'DIAJUKAN',
                                                    'status_baru' => 'DIREVIEW',
                                                    'created_at' => $penugasan->tanggal_tugas ?? ($proposal->tanggal_submit ? \Carbon\Carbon::parse($proposal->tanggal_submit)->addHours(12) : $proposal->created_at->addHours(12)),
                                                    'keterangan' => 'Reviewer ' . ($penugasan->reviewer->nama_lengkap ?? '') . ' ditugaskan, proposal dalam proses penilaian.',
                                                    'pengguna' => $penugasan->operator ?? null
                                                ]);
                                            }
                                        }

                                        // Ensure terminal status exists
                                        if (in_array($proposal->status, ['DISETUJUI', 'DITOLAK', 'DIKEMBALIKAN'])) {
                                            $terminalLog = $rawLogs->first(fn($l) => $l->status_baru == $proposal->status);
                                            if (!$terminalLog) {
                                                $reconstructedLogs->push((object)[
                                                    'status_lama' => 'DIREVIEW',
                                                    'status_baru' => $proposal->status,
                                                    'created_at' => $proposal->updated_at ?? $proposal->tanggal_didanai ?? $proposal->created_at->addDays(5),
                                                    'keterangan' => $proposal->keterangan_status ?? 'Penetapan status oleh operator LPPM.',
                                                    'pengguna' => null
                                                ]);
                                            }
                                        }

                                        // Merge and sort
                                        $mergedLogs = $rawLogs->concat($reconstructedLogs);
                                        $logs = $mergedLogs->sortBy(function($l) {
                                            return \Carbon\Carbon::parse($l->created_at)->timestamp;
                                        })->values();

                                        $prevTime = null;
                                    @endphp

                                    @foreach($logs as $index => $log)
                                        @php
                                            $currentTime = \Carbon\Carbon::parse($log->created_at);
                                            $durationStr = null;
                                            if ($prevTime) {
                                                $diff = $prevTime->diff($currentTime);
                                                $parts = [];
                                                if ($diff->y > 0) $parts[] = $diff->y . ' thn';
                                                if ($diff->m > 0) $parts[] = $diff->m . ' bln';
                                                if ($diff->d > 0) $parts[] = $diff->d . ' hari';
                                                if ($diff->h > 0) $parts[] = $diff->h . ' jam';
                                                if ($diff->i > 0) $parts[] = $diff->i . ' mnt';
                                                
                                                $durationStr = empty($parts) ? 'Kurang dari 1 menit' : implode(', ', $parts);
                                            }
                                            $prevTime = $currentTime;

                                            $status = $log->status_baru;
                                            $icon = 'bi-journal';
                                            $color = '#64748b';
                                            $bgLight = '#f8fafc';
                                            $borderTheme = '#cbd5e1';

                                            if ($status == 'DRAFT') {
                                                $icon = 'bi-file-earmark-diff';
                                                $color = '#d97706';
                                                $bgLight = '#fffbeb';
                                                $borderTheme = '#fef3c7';
                                            } elseif ($status == 'DIAJUKAN') {
                                                $icon = 'bi-send-fill';
                                                $color = '#0284c7';
                                                $bgLight = '#f0f9ff';
                                                $borderTheme = '#e0f2fe';
                                            } elseif ($status == 'DIREVIEW') {
                                                $icon = 'bi-search';
                                                $color = '#7c3aed';
                                                $bgLight = '#faf5ff';
                                                $borderTheme = '#f3e8ff';
                                            } elseif ($status == 'DISETUJUI' || $status == 'SELESAI') {
                                                $icon = 'bi-check-circle-fill';
                                                $color = '#16a34a';
                                                $bgLight = '#f0fdf4';
                                                $borderTheme = '#dcfce7';
                                            } elseif ($status == 'DITOLAK') {
                                                $icon = 'bi-x-circle-fill';
                                                $color = '#dc2626';
                                                $bgLight = '#fef2f2';
                                                $borderTheme = '#fee2e2';
                                            } elseif ($status == 'DIKEMBALIKAN') {
                                                $icon = 'bi-arrow-counterclockwise';
                                                $color = '#ea580c';
                                                $bgLight = '#fff7ed';
                                                $borderTheme = '#ffedd5';
                                            }
                                        @endphp

                                        <div class="position-relative mb-4">
                                            <div class="position-absolute d-flex align-items-center justify-content-center" 
                                                 style="left: -32px; top: 0; width: 24px; height: 24px; border-radius: 50%; background: white; border: 2px solid {{ $color }}; color: {{ $color }}; z-index: 1; font-size: 0.75rem;">
                                                <i class="bi {{ $icon }}"></i>
                                            </div>

                                            <div class="card border shadow-none" style="border-radius: 10px; border-color: {{ $borderTheme }} !important; background-color: {{ $bgLight }};">
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                                        <div>
                                                            <span class="badge" style="background-color: {{ $color }}; color: white; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.04em;">
                                                                {{ $status }}
                                                            </span>
                                                            @if($durationStr)
                                                                <span class="badge bg-white text-dark border ms-2" style="font-size: 0.7rem; font-weight: 600; border-radius: 5px;">
                                                                    <i class="bi bi-hourglass-split text-muted me-1"></i> Durasi langkah: <strong>{{ $durationStr }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div class="text-muted" style="font-size: 0.8rem;">
                                                            <i class="bi bi-clock me-1"></i> {{ $currentTime->format('d M Y H:i') }}
                                                        </div>
                                                    </div>

                                                    <p class="mt-2 mb-2 text-dark" style="font-size: 0.9rem; line-height: 1.5; font-weight: 500;">
                                                        {{ $log->keterangan }}
                                                    </p>

                                                    <div class="d-flex justify-content-between align-items-center flex-wrap pt-2 border-top mt-2" style="border-color: rgba(0,0,0,0.05) !important;">
                                                        <div class="text-muted" style="font-size: 0.75rem;">
                                                            <i class="bi bi-person-circle me-1"></i> Aktor: <strong style="color: #334155;">{{ $log->pengguna->name ?? 'Sistem / Operator' }}</strong>
                                                        </div>
                                                        @if($loop->first)
                                                            <span class="text-muted" style="font-size: 0.75rem; font-style: italic;">
                                                                Titik Mulai Usulan
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @if($loop->last && !in_array($status, ['DISETUJUI', 'DITOLAK', 'SELESAI']))
                                            @php
                                                $now = \Carbon\Carbon::now();
                                                $diffActive = $currentTime->diff($now);
                                                $partsActive = [];
                                                if ($diffActive->y > 0) $partsActive[] = $diffActive->y . ' thn';
                                                if ($diffActive->m > 0) $partsActive[] = $diffActive->m . ' bln';
                                                if ($diffActive->d > 0) $partsActive[] = $diffActive->d . ' hari';
                                                if ($diffActive->h > 0) $partsActive[] = $diffActive->h . ' jam';
                                                if ($diffActive->i > 0) $partsActive[] = $diffActive->i . ' mnt';
                                                
                                                $activeDuration = empty($partsActive) ? 'Baru saja' : implode(', ', $partsActive);
                                            @endphp
                                            <div class="alert alert-primary d-flex align-items-center gap-2 border-0 shadow-none mb-0" 
                                                 style="border-radius: 8px; margin-left: 0; background-color: #eff6ff; color: #1d4ed8; font-size: 0.85rem; font-weight: 500;">
                                                <i class="bi bi-info-circle-fill fs-5"></i>
                                                <div>
                                                    Siklus usulan sedang aktif di status <strong class="text-uppercase">{{ $status }}</strong> selama <strong>{{ $activeDuration }}</strong>.
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchView(mode) {
        const docxView = document.getElementById('docx-substansi-view');
        const defaultView = document.getElementById('default-substansi-view');
        const btnDocx = document.getElementById('btn-view-docx');
        const btnDefault = document.getElementById('btn-view-default');
        
        if (!docxView || !defaultView) return;
        
        if (mode === 'docx') {
            docxView.style.setProperty('display', 'flex', 'important');
            defaultView.style.display = 'none';
            btnDocx.classList.add('active');
            btnDefault.classList.remove('active');
        } else {
            docxView.style.setProperty('display', 'none', 'important');
            defaultView.style.display = 'block';
            btnDocx.classList.remove('active');
            btnDefault.classList.add('active');
        }
    }
    window.switchView = switchView;

    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function (event) {
                document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn => {
                    btn.classList.remove('text-primary');
                    btn.classList.add('text-secondary');
                    btn.style.color = '';
                });
                event.target.classList.remove('text-secondary');
                event.target.style.color = '#3b82f6';
            });
        });
    });
</script>
@endpush
