@extends('layouts.admin')

@section('title', 'Manajemen Usulan Proposal')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Proposal Masuk</li>
@endsection

@section('content')
{{-- Filter Card --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form action="{{ route('admin.penelitian.proposal.index') }}" method="GET" class="row g-2">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul, kode, atau ketua..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">-- Semua Jenis --</option>
                    <option value="PENELITIAN" {{ request('jenis') == 'PENELITIAN' ? 'selected' : '' }}>Penelitian</option>
                    <option value="PENGABDIAN" {{ request('jenis') == 'PENGABDIAN' ? 'selected' : '' }}>Pengabdian (PkM)</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Status --</option>
                    <option value="DIAJUKAN" {{ request('status') == 'DIAJUKAN' ? 'selected' : '' }}>DIAJUKAN</option>
                    <option value="DIREVIEW" {{ request('status') == 'DIREVIEW' ? 'selected' : '' }}>DIREVIEW</option>
                    <option value="DISETUJUI" {{ request('status') == 'DISETUJUI' ? 'selected' : '' }}>DISETUJUI</option>
                    <option value="DITOLAK" {{ request('status') == 'DITOLAK' ? 'selected' : '' }}>DITOLAK</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="id_tahun" class="form-select form-select-sm">
                    <option value="">-- Tahun --</option>
                    @foreach($tahuns as $th)
                        <option value="{{ $th->id_tahun }}" {{ request('id_tahun') == $th->id_tahun ? 'selected' : '' }}>{{ $th->tahun }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="id_skema" class="form-select form-select-sm">
                    <option value="">-- Skema --</option>
                    @foreach($skemas as $sk)
                        <option value="{{ $sk->id_skema }}" {{ request('id_skema') == $sk->id_skema ? 'selected' : '' }}>{{ $sk->nama_skema }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold">Filter</button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('admin.penelitian.proposal.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;">Daftar Usulan Penelitian Masuk</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;">
                    <tr>
                        <th class="ps-4 py-3">Proposal</th>
                        <th class="py-3">Ketua Pengusul</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Reviewer & Hasil</th>
                        <th class="pe-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($proposals as $prop)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-primary">{{ $prop->judul }}</div>
                                <div class="text-muted" style="font-size:.75rem;">
                                    Kode: {{ $prop->kode_proposal }} | Skema: {{ $prop->skema->nama_skema ?? '-' }}
                                </div>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <button class="btn btn-xs btn-outline-secondary py-0 px-2 fw-semibold" style="font-size: .7rem; border-radius: 4px; padding: 2px 6px;" data-bs-toggle="modal" data-bs-target="#historyModal-{{ $prop->id_proposal }}">
                                        <i class="bi bi-clock-history me-1"></i> SLA & Riwayat
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $prop->ketua->nama_lengkap ?? '-' }}</div>
                                <div class="text-muted" style="font-size:.75rem;">NIDN: {{ $prop->ketua->nidn ?? '-' }}</div>
                            </td>
                            <td>
                                @php
                                    $badge = 'secondary';
                                    if ($prop->status == 'DIAJUKAN') $badge = 'info text-dark';
                                    if ($prop->status == 'DIREVIEW') $badge = 'warning text-dark';
                                    if ($prop->status == 'DISETUJUI') $badge = 'success';
                                    if ($prop->status == 'DITOLAK') $badge = 'danger';
                                    if ($prop->status == 'DIKEMBALIKAN') $badge = 'secondary';

                                    $latestLog = $prop->logStatus->last();
                                    $slaText = null;
                                    if ($latestLog) {
                                        $logTime = \Carbon\Carbon::parse($latestLog->created_at);
                                        if (!in_array($prop->status, ['DISETUJUI', 'DITOLAK', 'SELESAI'])) {
                                            $diff = $logTime->diff(\Carbon\Carbon::now());
                                            $parts = [];
                                            if ($diff->y > 0) $parts[] = $diff->y . ' thn';
                                            if ($diff->m > 0) $parts[] = $diff->m . ' bln';
                                            if ($diff->d > 0) $parts[] = $diff->d . ' hari';
                                            if ($diff->h > 0) $parts[] = $diff->h . ' jam';
                                            if ($diff->i > 0) $parts[] = $diff->i . ' mnt';
                                            $slaText = empty($parts) ? 'Baru saja' : implode(' ', array_slice($parts, 0, 2));
                                        } else {
                                            // Total SLA from created_at to final update
                                            $diff = \Carbon\Carbon::parse($prop->created_at)->diff($logTime);
                                            $parts = [];
                                            if ($diff->y > 0) $parts[] = $diff->y . ' thn';
                                            if ($diff->m > 0) $parts[] = $diff->m . ' bln';
                                            if ($diff->d > 0) $parts[] = $diff->d . ' hari';
                                            if ($diff->h > 0) $parts[] = $diff->h . ' jam';
                                            if ($diff->i > 0) $parts[] = $diff->i . ' mnt';
                                            $slaText = empty($parts) ? '-' : implode(' ', array_slice($parts, 0, 2));
                                        }
                                    } else {
                                        // Fallback if logs are empty (historical records)
                                        $startTime = \Carbon\Carbon::parse($prop->created_at);
                                        $endTime = !in_array($prop->status, ['DISETUJUI', 'DITOLAK', 'SELESAI']) ? \Carbon\Carbon::now() : \Carbon\Carbon::parse($prop->updated_at);
                                        $diff = $startTime->diff($endTime);
                                        $parts = [];
                                        if ($diff->y > 0) $parts[] = $diff->y . ' thn';
                                        if ($diff->m > 0) $parts[] = $diff->m . ' bln';
                                        if ($diff->d > 0) $parts[] = $diff->d . ' hari';
                                        if ($diff->h > 0) $parts[] = $diff->h . ' jam';
                                        if ($diff->i > 0) $parts[] = $diff->i . ' mnt';
                                        $slaText = empty($parts) ? '-' : implode(' ', array_slice($parts, 0, 2));
                                    }
                                @endphp
                                <span class="badge bg-{{ $badge }}">{{ $prop->status }}</span>
                                @if($slaText)
                                    <div class="mt-1 small" style="font-size: 0.72rem; font-weight: 600; color: #475569;">
                                        <i class="bi bi-hourglass-split me-1 text-primary"></i> SLA: <span class="text-dark">{{ $slaText }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                @php
                                    $penugasan = $prop->reviewerPenugasan->first();
                                @endphp
                                @if($penugasan)
                                    <div class="fw-bold text-dark small"><i class="bi bi-person-check me-1"></i>{{ $penugasan->reviewer->nama_lengkap }}</div>
                                    @if($penugasan->formPenilaian)
                                        @php
                                            $rec = $penugasan->formPenilaian->rekomendasi;
                                            $recBadge = 'secondary';
                                            if($rec == 'DISETUJUI') $recBadge = 'success';
                                            if($rec == 'REVISI') $recBadge = 'warning text-dark';
                                            if($rec == 'DITOLAK') $recBadge = 'danger';
                                        @endphp
                                        <div class="mt-1">
                                            <span class="badge bg-{{ $recBadge }}" style="font-size: .7rem;">{{ $rec }}</span>
                                            <span class="badge bg-light text-dark border" style="font-size: .7rem;">Skor: {{ $penugasan->formPenilaian->total_skor }}</span>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-muted border mt-1" style="font-size: .7rem;">MENUNGGU REVIEW</span>
                                    @endif
                                @else
                                    <span class="text-muted small">Belum di-assign</span>
                                @endif
                            </td>
                             <td class="pe-4 text-center">
                                 @if($penugasan)
                                     <div class="d-flex flex-column gap-1 align-items-center mb-2">
                                         @if($penugasan->formPenilaian)
                                             <button class="btn btn-sm btn-outline-info w-100" style="border-radius:6px; font-size:.75rem;" data-bs-toggle="modal" data-bs-target="#commentModal-{{ $prop->id_proposal }}">
                                                 <i class="bi bi-chat-left-text me-1"></i> Lihat Catatan
                                             </button>
                                             <a href="{{ route('admin.penelitian.proposal.review.edit', $penugasan->id_penugasan) }}" class="btn btn-sm btn-outline-warning w-100" style="border-radius:6px; font-size:.75rem;">
                                                 <i class="bi bi-pencil me-1"></i> Edit Review
                                             </a>
                                         @else
                                             <a href="{{ route('admin.penelitian.proposal.review.edit', $penugasan->id_penugasan) }}" class="btn btn-sm btn-outline-primary w-100" style="border-radius:6px; font-size:.75rem;">
                                                 <i class="bi bi-plus-circle me-1"></i> Bantu Isi Review
                                             </a>
                                         @endif

                                         @if($prop->status == 'DIREVIEW')
                                             <button class="btn btn-sm btn-success w-100" style="border-radius:6px; font-size:.75rem;" data-bs-toggle="modal" data-bs-target="#statusModal-{{ $prop->id_proposal }}">
                                                 <i class="bi bi-check2-circle me-1"></i> Tetapkan Status
                                             </button>
                                         @endif
                                     </div>

                                     <!-- Modal Lihat Catatan Reviewer -->
                                     @if($penugasan->formPenilaian)
                                     <div class="modal fade text-start" id="commentModal-{{ $prop->id_proposal }}" tabindex="-1" aria-hidden="true">
                                         <div class="modal-dialog modal-dialog-centered">
                                             <div class="modal-content" style="border-radius:12px;border:none;">
                                                 <div class="modal-header border-bottom">
                                                     <h5 class="modal-title fw-bold">Catatan Reviewer</h5>
                                                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                 </div>
                                                 <div class="modal-body">
                                                     <div class="p-3 bg-light rounded-3 mb-3">
                                                         <div class="fw-bold text-muted small mb-1">Nama Reviewer:</div>
                                                         <div class="fw-bold">{{ $penugasan->reviewer->nama_lengkap }}</div>
                                                     </div>
                                                     <div class="mb-3">
                                                         <label class="fw-bold text-muted small d-block mb-1">Rekomendasi:</label>
                                                         <span class="badge bg-{{ $recBadge }}">{{ $rec }}</span>
                                                     </div>
                                                     <div class="mb-0">
                                                         <label class="fw-bold text-muted small d-block mb-1">Catatan / Note Reviewer:</label>
                                                         <div class="p-3 border rounded bg-white" style="white-space: pre-wrap; font-size: .9rem; min-height: 100px;">{{ $penugasan->formPenilaian->note_reviewer }}</div>
                                                     </div>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                     @endif

                                     <!-- Modal Tetapkan Status -->
                                     <div class="modal fade text-start" id="statusModal-{{ $prop->id_proposal }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius:12px;border:none;">
                                                <div class="modal-header border-bottom-0">
                                                    <h5 class="modal-title fw-bold">Penetapan Hasil Review</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.penelitian.proposal.set_status', $prop->id_proposal) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        @if($penugasan->formPenilaian)
                                                        <div class="alert alert-info border-0 py-2 px-3 mb-3" style="font-size: .85rem;">
                                                            <i class="bi bi-info-circle-fill me-2"></i>
                                                            Rekomendasi Reviewer: <strong>{{ $penugasan->formPenilaian->rekomendasi }}</strong>
                                                        </div>
                                                        @endif

                                                        <p class="text-muted" style="font-size:.9rem;">Tetapkan status akhir untuk proposal <strong>{{ Str::limit($prop->judul, 40) }}</strong> setelah proses review selesai.</p>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Status Penetapan <span class="text-danger">*</span></label>
                                                            <select name="status_penetapan" class="form-select" id="selectStatus-{{ $prop->id_proposal }}" required onchange="toggleSkUpload({{ $prop->id_proposal }})">
                                                                <option value="">-- Pilih Status --</option>
                                                                <option value="DISETUJUI">Didanai (Disetujui)</option>
                                                                <option value="DIKEMBALIKAN">Dikembalikan (Revisi)</option>
                                                                <option value="DITOLAK">Tidak Didanai (Ditolak)</option>
                                                            </select>
                                                        </div>

                                                        <div id="skUpload-{{ $prop->id_proposal }}" class="mb-3" style="display:none;">
                                                            <label class="form-label fw-bold">Upload SK Pengumuman / Penetapan (PDF) <span class="text-danger">*</span></label>
                                                            <input type="file" name="file_sk_pengumuman" class="form-control" accept="application/pdf">
                                                            <small class="text-muted">SK akan dapat diunduh oleh dosen pengusul.</small>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Keterangan / Catatan Operator</label>
                                                            <textarea name="keterangan_status" class="form-control" rows="3" placeholder="Catatan opsional..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top-0 bg-light" style="border-radius:0 0 12px 12px;">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Penetapan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <button class="btn btn-sm btn-outline-primary w-100" style="border-radius:6px;" data-bs-toggle="modal" data-bs-target="#assignModal-{{ $prop->id_proposal }}">
                                        <i class="bi bi-person-plus-fill me-1"></i> Assign
                                    </button>

                                    <!-- Modal Assign -->
                                    <div class="modal fade text-start" id="assignModal-{{ $prop->id_proposal }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius:12px;border:none;">
                                                <div class="modal-header border-bottom-0">
                                                    <h5 class="modal-title fw-bold">Penugasan Reviewer</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.penelitian.proposal.assign_reviewer', $prop->id_proposal) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <p class="text-muted" style="font-size:.9rem;">Pilih dosen yang akan bertugas mereview proposal <strong>{{ Str::limit($prop->judul, 40) }}</strong>.</p>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Pilih Reviewer <span class="text-danger">*</span></label>
                                                            <select name="id_reviewer" class="form-select" required>
                                                                <option value="">-- Pilih Dosen --</option>
                                                                @foreach($dosens as $dosen)
                                                                    @if($dosen->id_dosen != $prop->id_ketua)
                                                                        <option value="{{ $dosen->id_dosen }}">{{ $dosen->nama_lengkap }}</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Batas Waktu Review <span class="text-danger">*</span></label>
                                                            <input type="date" name="batas_review" class="form-control" value="{{ date('Y-m-d', strtotime('+14 days')) }}" required>
                                                        </div>

                                                        <hr>
                                                        <h6 class="fw-bold text-primary mb-2">Data SK Penugasan</h6>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-2">
                                                                <label class="form-label fw-bold" style="font-size:.8rem;">Nomor SK <span class="text-danger">*</span></label>
                                                                <input type="text" name="nomor_sk" class="form-control form-control-sm" required placeholder="Contoh: 123/SK/2026">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label class="form-label fw-bold" style="font-size:.8rem;">Tanggal SK <span class="text-danger">*</span></label>
                                                                <input type="date" name="tanggal_sk" class="form-control form-control-sm" required value="{{ date('Y-m-d') }}">
                                                            </div>
                                                            <div class="col-md-12 mb-2">
                                                                <label class="form-label fw-bold" style="font-size:.8rem;">Judul SK <span class="text-danger">*</span></label>
                                                                <input type="text" name="judul_sk" class="form-control form-control-sm" required placeholder="SK Penugasan Reviewer...">
                                                            </div>
                                                            <div class="col-md-12 mb-2">
                                                                <label class="form-label fw-bold" style="font-size:.8rem;">File SK Penugasan (PDF) <span class="text-danger">*</span></label>
                                                                <input type="file" name="file_sk" class="form-control form-control-sm" accept="application/pdf" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top-0 bg-light" style="border-radius:0 0 12px 12px;">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Penugasan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Modal Riwayat & SLA -->
                                <div class="modal fade text-start" id="historyModal-{{ $prop->id_proposal }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="border-radius:12px;border:none;">
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Alur & SLA Proposal</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                                                <div class="mb-3 p-3 bg-light rounded-3">
                                                    <div class="fw-bold" style="font-size: 1rem; color: #1e293b;">{{ $prop->judul }}</div>
                                                    <div class="text-muted mt-1" style="font-size: .8rem;">
                                                        Ketua: <strong>{{ $prop->ketua->nama_lengkap ?? '-' }}</strong> | Kode: {{ $prop->kode_proposal }}
                                                    </div>
                                                </div>

                                                <div class="position-relative" style="padding-left: 20px; border-left: 2px solid #e2e8f0; margin-left: 15px;">
                                                    @php
                                                        $rawLogs = $prop->logStatus ?? collect();
                                                        $reconstructedLogs = collect();

                                                        // Ensure DRAFT exists
                                                        $draftLog = $rawLogs->first(fn($l) => $l->status_baru == 'DRAFT');
                                                        if (!$draftLog) {
                                                            $reconstructedLogs->push((object)[
                                                                'status_lama' => null,
                                                                'status_baru' => 'DRAFT',
                                                                'created_at' => $prop->created_at,
                                                                'keterangan' => 'Draft usulan proposal berhasil dibuat.',
                                                                'pengguna' => $prop->ketua->pengguna ?? null
                                                            ]);
                                                        }

                                                        // Ensure DIAJUKAN exists if submit date is present
                                                        $diajukanLog = $rawLogs->first(fn($l) => $l->status_baru == 'DIAJUKAN');
                                                        if (!$diajukanLog && $prop->tanggal_submit) {
                                                            $reconstructedLogs->push((object)[
                                                                'status_lama' => 'DRAFT',
                                                                'status_baru' => 'DIAJUKAN',
                                                                'created_at' => $prop->tanggal_submit,
                                                                'keterangan' => 'Proposal diajukan oleh Ketua Pengusul.',
                                                                'pengguna' => $prop->ketua->pengguna ?? null
                                                            ]);
                                                        }

                                                        // Ensure DIREVIEW exists if status >= DIREVIEW
                                                        $direviewLog = $rawLogs->first(fn($l) => $l->status_baru == 'DIREVIEW');
                                                        if (!$direviewLog && in_array($prop->status, ['DIREVIEW', 'DISETUJUI', 'DITOLAK', 'DIKEMBALIKAN'])) {
                                                            $penugasanObj = $prop->reviewerPenugasan->first();
                                                            if ($penugasanObj) {
                                                                $reconstructedLogs->push((object)[
                                                                    'status_lama' => 'DIAJUKAN',
                                                                    'status_baru' => 'DIREVIEW',
                                                                    'created_at' => $penugasanObj->tanggal_tugas ?? ($prop->tanggal_submit ? \Carbon\Carbon::parse($prop->tanggal_submit)->addHours(12) : $prop->created_at->addHours(12)),
                                                                    'keterangan' => 'Reviewer ' . ($penugasanObj->reviewer->nama_lengkap ?? '') . ' ditugaskan, proposal dalam proses penilaian.',
                                                                    'pengguna' => $penugasanObj->operator ?? null
                                                                ]);
                                                            }
                                                        }

                                                        // Ensure terminal status exists
                                                        if (in_array($prop->status, ['DISETUJUI', 'DITOLAK', 'DIKEMBALIKAN'])) {
                                                            $terminalLog = $rawLogs->first(fn($l) => $l->status_baru == $prop->status);
                                                            if (!$terminalLog) {
                                                                $reconstructedLogs->push((object)[
                                                                    'status_lama' => 'DIREVIEW',
                                                                    'status_baru' => $prop->status,
                                                                    'created_at' => $prop->updated_at ?? $prop->tanggal_didanai ?? $prop->created_at->addDays(5),
                                                                    'keterangan' => $prop->keterangan_status ?? 'Penetapan status oleh operator LPPM.',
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
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-black-50"></i>
                                Belum ada usulan proposal yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($proposals->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $proposals->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });

    function toggleSkUpload(idProposal) {
        const select = document.getElementById('selectStatus-' + idProposal);
        const skUpload = document.getElementById('skUpload-' + idProposal);
        const fileInput = skUpload.querySelector('input[type="file"]');
        
        if (select.value === 'DISETUJUI') {
            skUpload.style.display = 'block';
            fileInput.setAttribute('required', 'required');
        } else {
            skUpload.style.display = 'none';
            fileInput.removeAttribute('required');
        }
    }
</script>
@endpush
