@extends('layouts.admin')

@section('title', 'Detail Usulan Pengabdian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dosen.pengabdian.usulan.index') }}">Usulan Proposal</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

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
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-file-earmark-richtext me-2"></i>Substansi Usulan</h6>
                            </div>
                            <div class="card-body p-4">
                                @if($proposal->substansi)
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

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
