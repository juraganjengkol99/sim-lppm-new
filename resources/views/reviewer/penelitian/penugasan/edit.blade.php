@extends('layouts.admin')

@section('title', 'Borang Penilaian Proposal')

@push('styles')
<style>
    .score-input {
        width: 80px;
        text-align: center;
        font-weight: bold;
        font-size: 1.1rem;
    }
</style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('reviewer.penelitian.penugasan.index') }}">Penugasan</a></li>
    <li class="breadcrumb-item active">Borang Penilaian</li>
@endsection

@section('content')
<div class="row">
    <!-- Informasi Proposal -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 20px; border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-info-square me-2"></i>Informasi Proposal</h6>
            </div>
            <div class="card-body p-4" style="font-size:0.9rem;">
                <p class="text-muted mb-1">Judul Proposal:</p>
                <h6 class="fw-bold lh-base">{{ $penugasan->proposal->judul }}</h6>
                <hr>
                
                <p class="text-muted mb-1">Ketua Pengusul:</p>
                <div class="fw-bold">{{ $penugasan->proposal->ketua->nama_lengkap ?? '-' }}</div>
                <div class="text-muted mb-3">NIDN: {{ $penugasan->proposal->ketua->nidn ?? '-' }}</div>

                <p class="text-muted mb-1">Skema & Ruang Lingkup:</p>
                <div class="fw-bold mb-3">{{ $penugasan->proposal->skema->nama_skema ?? '-' }} ({{ $penugasan->proposal->ruang_lingkup }})</div>

                <p class="text-muted mb-1">Total Dana Diusulkan:</p>
                <div class="fw-bold fs-5 text-success mb-4">
                    Rp {{ number_format($penugasan->proposal->rab->sum('total') ?? 0, 0, ',', '.') }}
                </div>

                @php
                    $doc = $penugasan->proposal->dokumen->where('jenis_dokumen', 'PROPOSAL_LENGKAP')->first();
                @endphp
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary fw-bold" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalDetailProposal">
                        <i class="bi bi-eye me-2"></i> Lihat Detail Usulan
                    </button>
                    @if($doc)
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-danger fw-bold" style="border-radius:8px;">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Lihat File Proposal
                        </a>
                    @else
                        <div class="alert alert-danger p-2 text-center mb-0" style="font-size:.85rem; border-radius:8px;">
                            File Proposal Tidak Ditemukan!
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail Proposal --}}
    <div class="modal fade" id="modalDetailProposal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content" style="border-radius:15px; border:none;">
                <div class="modal-header border-bottom-0 p-4">
                    <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Detail Usulan Proposal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 bg-light">
                    @php $proposal = $penugasan->proposal; @endphp
                    <div class="p-4 bg-white border-bottom">
                        <h5 class="fw-bold text-primary mb-1">{{ $proposal->judul }}</h5>
                        <p class="text-muted mb-0">Kode: {{ $proposal->kode_proposal }} | Skema: {{ $proposal->skema->nama_skema ?? '-' }}</p>
                    </div>

                    <div class="p-4">
                        <!-- Nav Tabs -->
                        <ul class="nav nav-pills mb-4 bg-white p-2 shadow-sm d-flex justify-content-between" style="border-radius:10px;">
                            <li class="nav-item">
                                <a class="nav-link active fw-bold small" data-bs-toggle="pill" href="#det-identitas"><i class="bi bi-info-circle"></i> Identitas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-bold small" data-bs-toggle="pill" href="#det-anggota"><i class="bi bi-people"></i> Peneliti</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-bold small" data-bs-toggle="pill" href="#det-substansi"><i class="bi bi-file-text"></i> Substansi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-bold small" data-bs-toggle="pill" href="#det-rab"><i class="bi bi-cash-stack"></i> RAB</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-bold small" data-bs-toggle="pill" href="#det-luaran"><i class="bi bi-journal-check"></i> Luaran</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-bold small" data-bs-toggle="pill" href="#det-mitra"><i class="bi bi-handshake"></i> Mitra</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-bold small" data-bs-toggle="pill" href="#det-dokumen"><i class="bi bi-paperclip"></i> Dokumen</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Identitas -->
                            <div class="tab-pane fade show active" id="det-identitas">
                                <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                                    <div class="card-body p-4">
                                        <div class="row g-4">
                                            <div class="col-md-12">
                                                <label class="form-label fw-bold text-muted small">Judul Usulan</label>
                                                <div class="fw-bold fs-5">{{ $proposal->judul }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold text-muted small">Skema & Kelompok</label>
                                                <div class="fw-bold">{{ $proposal->skema->nama_skema ?? '-' }} ({{ $proposal->kelompok_skema ?? '-' }})</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold text-muted small">Bidang Fokus</label>
                                                <div class="fw-bold text-primary">{{ $proposal->bidangFokus->nama_bidang ?? '-' }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold text-muted small">Rumpun Ilmu</label>
                                                <div class="fw-bold">{{ $proposal->rumpunIlmu->nama_rumpun ?? '-' }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold text-muted small">Tahun Pelaksanaan</label>
                                                <div class="fw-bold">{{ $proposal->tahun_pelaksanaan }} (Selama {{ $proposal->lama_kegiatan }} Tahun)</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold text-muted small">Target TKT</label>
                                                <div class="fw-bold"><span class="badge bg-info text-dark">Level {{ $proposal->target_tkt ?? '-' }}</span></div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold text-muted small">Tema Penelitian</label>
                                                <div class="fw-bold">{{ $proposal->tema_penelitian ?? '-' }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold text-muted small">Topik Penelitian</label>
                                                <div class="fw-bold">{{ $proposal->topik_penelitian ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Anggota -->
                            <div class="tab-pane fade" id="det-anggota">
                                <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                                    <div class="card-header bg-white border-bottom p-3 fw-bold"><i class="bi bi-person-badge me-2"></i>Tim Peneliti (Ketua & Anggota Dosen)</div>
                                    <div class="card-body p-0">
                                        <table class="table table-hover mb-0 small">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-3">Dosen</th>
                                                    <th>Identitas</th>
                                                    <th>Metrik SINTA</th>
                                                    <th>Peran & Tugas</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {{-- Ketua --}}
                                                <tr class="table-primary">
                                                    <td class="ps-3">
                                                        <div class="fw-bold">{{ $proposal->ketua->nama_lengkap }}</div>
                                                        <div class="text-muted small">{{ $proposal->ketua->nidn }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="small">{{ $proposal->ketua->unitKerja->nama_unit ?? '-' }}</div>
                                                        <div class="small text-muted">{{ $proposal->ketua->fungsional }} / {{ $proposal->ketua->pendidikan_terakhir }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="small">SINTA ID: {{ $proposal->sinta_id_ketua ?? '-' }}</div>
                                                        <div class="small">H-Index: {{ $proposal->h_index_ketua ?? 0 }}</div>
                                                        <div class="small text-muted">Score: {{ $proposal->sinta_score_overall_ketua ?? 0 }}</div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary mb-1">KETUA</span>
                                                        <div class="small text-muted">Koordinator Utama</div>
                                                    </td>
                                                </tr>
                                                {{-- Anggota --}}
                                                @foreach($proposal->anggotaDosen as $ad)
                                                <tr>
                                                    <td class="ps-3">
                                                        <div class="fw-bold">{{ $ad->dosen->nama_lengkap }}</div>
                                                        <div class="text-muted small">{{ $ad->dosen->nidn }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="small">{{ $ad->dosen->unitKerja->nama_unit ?? '-' }}</div>
                                                        <div class="small text-muted">{{ $ad->dosen->fungsional }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="small">SINTA ID: {{ $ad->dosen->sinta_id ?? '-' }}</div>
                                                        <div class="small">H-Index: {{ $ad->dosen->h_index ?? 0 }}</div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary mb-1">{{ $ad->peran }}</span>
                                                        <div class="small text-muted">{{ $ad->tugas }}</div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                @if($proposal->anggotaNonDosen->count() > 0)
                                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                                    <div class="card-header bg-white border-bottom p-3 fw-bold"><i class="bi bi-mortarboard me-2"></i>Anggota Mahasiswa</div>
                                    <div class="card-body p-0">
                                        <table class="table table-hover mb-0 small">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-3">Nama Mahasiswa</th>
                                                    <th>NIM / Unit</th>
                                                    <th>Tugas dalam Penelitian</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($proposal->anggotaNonDosen as $and)
                                                <tr>
                                                    <td class="ps-3">
                                                        <div class="fw-bold">{{ $and->nama_lengkap }}</div>
                                                        <div class="text-muted small">{{ $and->jenis }}</div>
                                                    </td>
                                                    <td>
                                                        <div>{{ $and->nim_nik }}</div>
                                                        <div class="small text-muted">{{ $and->id_unit ? $and->unitKerja->nama_unit : '-' }}</div>
                                                    </td>
                                                    <td>{{ $and->tugas }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Substansi (Abstrak) -->
                            <div class="tab-pane fade" id="det-substansi">
                                @if($proposal->substansi)
                                <div class="card border-0 shadow-sm mb-3" style="border-radius:12px; border-left: 4px solid #3b82f6 !important;">
                                    <div class="card-header bg-white border-bottom p-3 d-flex align-items-center gap-2">
                                        <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:.85rem;"><i class="bi bi-file-text-fill"></i></span>
                                        <div>
                                            <h6 class="mb-0 fw-bold">Abstrak Proposal</h6>
                                            <small class="text-muted" style="font-size:.75rem;">Ringkasan substansi usulan penelitian</small>
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="mb-4 p-3 bg-light rounded-3">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <span class="badge bg-primary" style="font-size:.7rem;">A</span>
                                                <span class="fw-bold" style="font-size:.85rem;color:#1e293b;">Latar Belakang &amp; Rumusan Masalah</span>
                                            </div>
                                            <div class="ps-3" style="font-size:.875rem;color:#334155;line-height:1.75;border-left:3px solid #3b82f6;">
                                                {!! nl2br(e(strip_tags($proposal->substansi->rumusan_masalah))) !!}
                                            </div>
                                        </div>

                                        <div class="p-3 bg-light rounded-3">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <span class="badge bg-success" style="font-size:.7rem;">B</span>
                                                <span class="fw-bold" style="font-size:.85rem;color:#1e293b;">Tujuan Penelitian</span>
                                            </div>
                                            <div class="ps-3" style="font-size:.875rem;color:#334155;line-height:1.75;border-left:3px solid #22c55e;">
                                                {!! nl2br(e(strip_tags($proposal->substansi->tujuan_penelitian))) !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white border-top-0 px-4 pb-3">
                                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Hanya abstrak yang ditampilkan di panel reviewer. Lihat file PDF proposal untuk detail lengkap.</small>
                                    </div>
                                </div>
                                @else
                                <div class="text-center p-5 text-muted">
                                    <i class="bi bi-file-earmark-x fs-1 d-block mb-3 opacity-25"></i>
                                    Data substansi usulan belum diisi.
                                </div>
                                @endif
                            </div>


                            <!-- RAB -->
                            <div class="tab-pane fade" id="det-rab">
                                {{-- Ringkasan Dana Diusulkan --}}
                                <div class="card border-0 shadow-sm mb-4" style="border-radius:12px; background: #f8fafc;">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold mb-3"><i class="bi bi-calculator me-2"></i>Ringkasan Dana yang Diusulkan</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-borderless mb-0">
                                                <thead>
                                                    <tr class="text-muted small uppercase">
                                                        <th>Tahun Ke</th>
                                                        <th class="text-end">Total Dana Diusulkan</th>
                                                        <th>Catatan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $grandTotalProposed = 0; @endphp
                                                    @foreach($proposal->danaDiusulkan as $dana)
                                                    @php $grandTotalProposed += $dana->total_dana; @endphp
                                                    <tr class="border-bottom">
                                                        <td class="py-2 fw-bold">Tahun Ke-{{ $dana->tahun_ke }}</td>
                                                        <td class="py-2 text-end fw-bold text-primary">Rp {{ number_format($dana->total_dana, 0, ',', '.') }}</td>
                                                        <td class="py-2 small text-muted">{{ $dana->keterangan ?: '-' }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td class="pt-3 fw-bold fs-6">TOTAL KESELURUHAN</td>
                                                        <td class="pt-3 text-end fw-bold fs-5 text-success">Rp {{ number_format($grandTotalProposed, 0, ',', '.') }}</td>
                                                        <td></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <h6 class="fw-bold mb-3 px-2"><i class="bi bi-list-check me-2"></i>Rincian Item Anggaran (RAB)</h6>

                                @php $rabsByYear = $proposal->rab->groupBy('tahun_ke'); @endphp
                                @forelse($rabsByYear as $tahun => $rabs)
                                <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                                    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                                        <span class="fw-bold"><i class="bi bi-calendar-event me-2 text-primary"></i>Anggaran Tahun Ke-{{ $tahun }}</span>
                                        <span class="badge bg-primary">Subtotal: Rp {{ number_format($rabs->sum('total'), 0, ',', '.') }}</span>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-0 small align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Kelompok & Komponen</th>
                                                        <th>Item / Rincian</th>
                                                        <th class="text-center">Vol</th>
                                                        <th class="text-end">Harga Satuan</th>
                                                        <th class="text-end">Total</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($rabs as $rab)
                                                    <tr>
                                                        <td>
                                                            <div class="fw-bold text-dark">{{ $rab->kelompok }}</div>
                                                            <div class="text-muted small">{{ $rab->komponen }}</div>
                                                        </td>
                                                        <td>{{ $rab->item }}</td>
                                                        <td class="text-center">{{ (float)$rab->volume }} {{ $rab->satuan }}</td>
                                                        <td class="text-end">{{ number_format($rab->harga_satuan, 0, ',', '.') }}</td>
                                                        <td class="text-end fw-bold text-success">{{ number_format($rab->total, 0, ',', '.') }}</td>
                                                        <td><small class="text-muted">{{ $rab->keterangan ?: '-' }}</small></td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center p-5 bg-white rounded shadow-sm">
                                    <i class="bi bi-cash-stack fs-1 d-block mb-2 opacity-25"></i>
                                    Belum ada data anggaran biaya.
                                </div>
                                @endforelse
                                
                                @if($proposal->rab->count() > 0)
                                <div class="alert alert-primary d-flex justify-content-between align-items-center mb-0" style="border-radius:12px;">
                                    <h6 class="mb-0 fw-bold">TOTAL KESELURUHAN ANGGARAN (SEMUA TAHUN)</h6>
                                    <h5 class="mb-0 fw-bold">Rp {{ number_format($proposal->rab->sum('total'), 0, ',', '.') }}</h5>
                                </div>
                                @endif
                            </div>

                            <!-- Luaran -->
                            <div class="tab-pane fade" id="det-luaran">
                                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                                    <div class="card-body p-0">
                                        <table class="table table-hover mb-0 small">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-3" width="50">No</th>
                                                    <th>Target Luaran (Wajib/Tambahan)</th>
                                                    <th class="text-center">Tahun Ke</th>
                                                    <th>Keterangan Tambahan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($proposal->luaran as $idx => $luaran)
                                                <tr>
                                                    <td class="ps-3 text-center">{{ $idx + 1 }}</td>
                                                    <td class="fw-bold">{{ $luaran->target }}</td>
                                                    <td class="text-center">{{ $luaran->tahun_ke }}</td>
                                                    <td>{{ $luaran->keterangan }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Mitra -->
                            <div class="tab-pane fade" id="det-mitra">
                                @forelse($proposal->mitra as $mitra)
                                <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
                                    <div class="card-body p-4">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="text-muted small fw-bold d-block">Nama Mitra & Institusi</label>
                                                <div class="fw-bold">{{ $mitra->nama_mitra }}</div>
                                                <div class="text-primary">{{ $mitra->institusi }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="text-muted small fw-bold d-block">Kontak / Surel</label>
                                                <div>{{ $mitra->surel ?? '-' }}</div>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="text-muted small fw-bold d-block">Kontribusi Dana / Peran</label>
                                                <div class="fw-bold text-success">Rp {{ number_format($mitra->dana_kontribusi, 0, ',', '.') }}</div>
                                                <div class="mt-1 small">{{ $mitra->keterangan }}</div>
                                            </div>
                                            @if($mitra->surat_kesanggupan_path)
                                            <div class="col-md-12">
                                                <a href="{{ asset('storage/' . $mitra->surat_kesanggupan_path) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                    <i class="bi bi-file-earmark-check me-1"></i> Lihat Surat Kesanggupan Mitra
                                                </a>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center p-5 text-muted bg-white rounded-3 shadow-sm">
                                    <i class="bi bi-handshake fs-1 d-block mb-2 opacity-25"></i>
                                    Tidak ada mitra kerjasama yang didaftarkan.
                                </div>
                                @endforelse
                            </div>

                            <!-- Dokumen -->
                            <div class="tab-pane fade" id="det-dokumen">
                                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                                    <div class="card-body p-0">
                                        <table class="table table-hover mb-0 small">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-3">Jenis Dokumen</th>
                                                    <th>Keterangan / Informasi</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($proposal->dokumen as $dok)
                                                <tr>
                                                    <td class="ps-3 fw-bold">{{ str_replace('_', ' ', $dok->jenis_dokumen) }}</td>
                                                    <td>
                                                        @if($dok->nama_jurnal) <div>Jurnal: <strong>{{ $dok->nama_jurnal }}</strong></div> @endif
                                                        @if($dok->url_artikel) <div class="text-truncate" style="max-width:300px;"><a href="{{ $dok->url_artikel }}" target="_blank">{{ $dok->url_artikel }}</a></div> @endif
                                                        <small class="text-muted">{{ $dok->keterangan }}</small>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($dok->file_path)
                                                        <a href="{{ asset('storage/' . $dok->file_path) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-file-pdf"></i>
                                                        </a>
                                                        @else
                                                        -
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Borang Penilaian -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-warning"><i class="bi bi-star-fill me-2"></i>Borang Evaluasi & Penilaian</h6>
                @if($penugasan->status == 'SELESAI')
                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Sudah Dinilai</span>
                @endif
            </div>
            <div class="card-body p-4">
                
                <form action="{{ route('reviewer.penelitian.penugasan.store', $penugasan->id_penugasan) }}" method="POST" id="formPenilaian">
                    @csrf
                    
                    @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius:10px;">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <div class="alert alert-info border-0 mb-4" style="border-radius:8px; font-size:.85rem;">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Berikan skor dari skala <strong>0 hingga 10</strong> untuk setiap komponen di bawah ini. Total skor akan dihitung secara otomatis.
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Kriteria Penilaian</th>
                                    <th width="120">Skor (0-10)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td><strong>Kebaruan & Kontribusi Ilmiah</strong><br><small class="text-muted">Tingkat orisinalitas dan signifikansi kontribusi penelitian terhadap ilmu pengetahuan.</small></td>
                                    <td><input type="number" name="kebaruan_kontribusi_ilmiah" class="form-control score-input" min="0" max="10" required value="{{ old('kebaruan_kontribusi_ilmiah', $penilaian->kebaruan_kontribusi_ilmiah ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td><strong>Kesesuaian Roadmap Prodi/Universitas</strong><br><small class="text-muted">Kesesuaian dengan Rencana Induk Penelitian (RIP) {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}.</small></td>
                                    <td><input type="number" name="kesesuaian_roadmap_prodi" class="form-control score-input" min="0" max="10" required value="{{ old('kesesuaian_roadmap_prodi', $penilaian->kesesuaian_roadmap_prodi ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                                <tr>
                                    <td class="text-center">3</td>
                                    <td><strong>Rumusan Masalah & Tujuan</strong><br><small class="text-muted">Kejelasan rumusan masalah dan kesesuaian dengan tujuan penelitian.</small></td>
                                    <td><input type="number" name="rumusan_masalah_tujuan" class="form-control score-input" min="0" max="10" required value="{{ old('rumusan_masalah_tujuan', $penilaian->rumusan_masalah_tujuan ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                                <tr>
                                    <td class="text-center">4</td>
                                    <td><strong>Tinjauan Pustaka & State of The Art</strong><br><small class="text-muted">Kedalaman referensi mutakhir dan penyajian gap penelitian.</small></td>
                                    <td><input type="number" name="tinjauan_pustaka_state_of_art" class="form-control score-input" min="0" max="10" required value="{{ old('tinjauan_pustaka_state_of_art', $penilaian->tinjauan_pustaka_state_of_art ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                                <tr>
                                    <td class="text-center">5</td>
                                    <td><strong>Metode Penelitian</strong><br><small class="text-muted">Ketepatan metode, tahapan, dan kelengkapan instrumen yang digunakan.</small></td>
                                    <td><input type="number" name="metode_penelitian" class="form-control score-input" min="0" max="10" required value="{{ old('metode_penelitian', $penilaian->metode_penelitian ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                                <tr>
                                    <td class="text-center">6</td>
                                    <td><strong>Kelayakan Pelaksanaan</strong><br><small class="text-muted">Kualifikasi tim pengusul dan kewajaran jadwal/tahapan.</small></td>
                                    <td><input type="number" name="kelayakan" class="form-control score-input" min="0" max="10" required value="{{ old('kelayakan', $penilaian->kelayakan ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                                <tr>
                                    <td class="text-center">7</td>
                                    <td><strong>Target Luaran Penelitian</strong><br><small class="text-muted">Kesesuaian target publikasi, paten, atau produk dengan skema pendanaan.</small></td>
                                    <td><input type="number" name="luaran_penelitian" class="form-control score-input" min="0" max="10" required value="{{ old('luaran_penelitian', $penilaian->luaran_penelitian ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                                <tr>
                                    <td class="text-center">8</td>
                                    <td><strong>Kewajaran RAB (Rincian Anggaran)</strong><br><small class="text-muted">Kesesuaian dan rasionalitas anggaran dengan metode dan luaran yang dijanjikan.</small></td>
                                    <td><input type="number" name="rab" class="form-control score-input" min="0" max="10" required value="{{ old('rab', $penilaian->rab ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                                <tr>
                                    <td class="text-center">9</td>
                                    <td><strong>Dampak Penelitian</strong><br><small class="text-muted">Manfaat bagi institusi, masyarakat, atau industri.</small></td>
                                    <td><input type="number" name="dampak_penelitian" class="form-control score-input" min="0" max="10" required value="{{ old('dampak_penelitian', $penilaian->dampak_penelitian ?? 0) }}" {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}></td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end fw-bold">TOTAL SKOR (Maksimal 90):</td>
                                    <td class="text-center fs-5 fw-bold text-primary" id="totalSkorDisplay">{{ $penilaian->total_skor ?? 0 }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Catatan / Komentar Reviewer <span class="text-danger">*</span></label>
                        <textarea name="note_reviewer" class="form-control" rows="5" placeholder="Berikan komentar, saran perbaikan, atau alasan persetujuan/penolakan..." required {{ $penugasan->status == 'SELESAI' ? 'readonly' : '' }}>{{ old('note_reviewer', $penilaian->note_reviewer ?? '') }}</textarea>
                    </div>

                    <div class="mb-4 p-3 {{ $errors->has('rekomendasi') ? 'bg-light border-danger' : 'bg-light border' }}" style="border-radius:10px; {{ $errors->has('rekomendasi') ? 'border-width: 2px;' : '' }}">
                        <label class="form-label fw-bold d-block mb-3">Rekomendasi Akhir <span class="text-danger">*</span></label>
                        
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input {{ $errors->has('rekomendasi') ? 'is-invalid' : '' }}" type="radio" name="rekomendasi" id="rek_setuju" value="DISETUJUI" {{ (old('rekomendasi', $penilaian->rekomendasi ?? '') == 'DISETUJUI') ? 'checked' : '' }} required {{ $penugasan->status == 'SELESAI' ? 'disabled' : '' }}>
                                <label class="form-check-label fw-bold text-success" for="rek_setuju">
                                    <i class="bi bi-check-circle-fill me-1"></i> DISETUJUI
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input {{ $errors->has('rekomendasi') ? 'is-invalid' : '' }}" type="radio" name="rekomendasi" id="rek_revisi" value="REVISI" {{ (old('rekomendasi', $penilaian->rekomendasi ?? '') == 'REVISI') ? 'checked' : '' }} {{ $penugasan->status == 'SELESAI' ? 'disabled' : '' }}>
                                <label class="form-check-label fw-bold text-warning text-dark" for="rek_revisi">
                                    <i class="bi bi-arrow-repeat me-1"></i> DIKEMBALIKAN UNTUK REVISI
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input {{ $errors->has('rekomendasi') ? 'is-invalid' : '' }}" type="radio" name="rekomendasi" id="rek_tolak" value="DITOLAK" {{ (old('rekomendasi', $penilaian->rekomendasi ?? '') == 'DITOLAK') ? 'checked' : '' }} {{ $penugasan->status == 'SELESAI' ? 'disabled' : '' }}>
                                <label class="form-check-label fw-bold text-danger" for="rek_tolak">
                                    <i class="bi bi-x-circle-fill me-1"></i> DITOLAK
                                </label>
                            </div>
                        </div>
                        @error('rekomendasi')
                            <div class="text-danger small mt-2 fw-bold"><i class="bi bi-exclamation-circle-fill me-1"></i> Harap pilih salah satu rekomendasi di atas!</div>
                        @enderror
                    </div>

                    @if($penugasan->status != 'SELESAI')
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold" onclick="return confirm('Apakah Anda yakin dengan penilaian ini? Penilaian yang sudah disubmit akan disimpan dan status akhir proposal akan ditetapkan oleh Operator.')">
                            <i class="bi bi-send-check me-2"></i> Simpan & Finalisasi Penilaian
                        </button>
                    </div>
                    @endif

                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const inputs = document.querySelectorAll('.score-input');
        const totalDisplay = document.getElementById('totalSkorDisplay');

        function calculateTotal() {
            let total = 0;
            inputs.forEach(input => {
                let val = parseInt(input.value);
                if(!isNaN(val)) {
                    total += val;
                }
            });
            totalDisplay.textContent = total;
            
            // Interactive color
            if(total >= 70) {
                totalDisplay.className = 'text-center fs-5 fw-bold text-success';
            } else if (total >= 50) {
                totalDisplay.className = 'text-center fs-5 fw-bold text-warning text-dark';
            } else {
                totalDisplay.className = 'text-center fs-5 fw-bold text-danger';
            }
        }

        inputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
            // Ensure bounds
            input.addEventListener('change', function() {
                if(this.value < 0) this.value = 0;
                if(this.value > 10) this.value = 10;
                calculateTotal();
            });
        });
        
        calculateTotal();
    });
</script>
@endpush
