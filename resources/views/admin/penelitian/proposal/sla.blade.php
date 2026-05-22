@extends('layouts.admin')

@section('title', 'Monitoring SLA & Alur Proses')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.penelitian.proposal.index') }}">Proposal Masuk</a></li>
    <li class="breadcrumb-item active">Monitoring SLA & Alur</li>
@endsection

@section('content')
@php
    $totalActive = \App\Models\ProposalPenelitian::whereNotIn('status', ['DRAFT', 'DISETUJUI', 'DITOLAK'])->count();
    $waitingReviewer = \App\Models\ProposalPenelitian::where('status', 'DIAJUKAN')->count();
    $underReview = \App\Models\ProposalPenelitian::where('status', 'DIREVIEW')->count();
    $waitingRevision = \App\Models\ProposalPenelitian::where('status', 'DIKEMBALIKAN')->count();
@endphp

{{-- Overview Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white;">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="small opacity-75 fw-bold">Total Siklus Aktif</div>
                    <div class="fs-3 fw-bold mt-1">{{ $totalActive }}</div>
                    <div class="small opacity-50 mt-1" style="font-size: 0.72rem;">Sedang diproses LPPM</div>
                </div>
                <div class="fs-1 opacity-25">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background: linear-gradient(135deg, #0369a1, #0284c7); color: white;">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="small opacity-75 fw-bold">Menunggu Reviewer</div>
                    <div class="fs-3 fw-bold mt-1">{{ $waitingReviewer }}</div>
                    <div class="small opacity-50 mt-1" style="font-size: 0.72rem;">Butuh penugasan reviewer</div>
                </div>
                <div class="fs-1 opacity-25">
                    <i class="bi bi-send-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background: linear-gradient(135deg, #6d28d9, #7c3aed); color: white;">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="small opacity-75 fw-bold">Dalam Proses Review</div>
                    <div class="fs-3 fw-bold mt-1">{{ $underReview }}</div>
                    <div class="small opacity-50 mt-1" style="font-size: 0.72rem;">Reviewer sedang menilai</div>
                </div>
                <div class="fs-1 opacity-25">
                    <i class="bi bi-search"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background: linear-gradient(135deg, #c2410c, #ea580c); color: white;">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="small opacity-75 fw-bold">Menunggu Revisi Dosen</div>
                    <div class="fs-3 fw-bold mt-1">{{ $waitingRevision }}</div>
                    <div class="small opacity-50 mt-1" style="font-size: 0.72rem;">Sedang dikembalikan ke pengusul</div>
                </div>
                <div class="fs-1 opacity-25">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Card --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form action="{{ route('admin.penelitian.proposal.sla') }}" method="GET" class="row g-2">
            <div class="col-md-4">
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
                    <option value="">-- Semua Status --</option>
                    <option value="DIAJUKAN" {{ request('status') == 'DIAJUKAN' ? 'selected' : '' }}>DIAJUKAN</option>
                    <option value="DIREVIEW" {{ request('status') == 'DIREVIEW' ? 'selected' : '' }}>DIREVIEW</option>
                    <option value="DISETUJUI" {{ request('status') == 'DISETUJUI' ? 'selected' : '' }}>DISETUJUI</option>
                    <option value="DITOLAK" {{ request('status') == 'DITOLAK' ? 'selected' : '' }}>DITOLAK</option>
                    <option value="DIKEMBALIKAN" {{ request('status') == 'DIKEMBALIKAN' ? 'selected' : '' }}>DIKEMBALIKAN</option>
                </select>
            </div>
            <div class="col-md-2 col-6">
                <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
            <div class="col-md-2 col-6">
                <a href="{{ route('admin.penelitian.proposal.sla') }}" class="btn btn-sm btn-outline-secondary w-100"><i class="bi bi-arrow-clockwise me-1"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Data Table --}}
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;"><i class="bi bi-stopwatch text-primary me-2"></i>Monitoring SLA Pengerjaan Proposal</h5>
        <div class="d-flex align-items-center flex-wrap gap-2 bg-light px-3 py-2 rounded-3 border" style="font-size: 0.78rem; border-color: #e2e8f0 !important; box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);">
            <span class="fw-bold text-muted me-1"><i class="bi bi-info-circle text-primary me-1"></i>Legenda Alur:</span>
            <div class="d-flex align-items-center gap-1 me-2">
                <span class="badge" style="font-size: 0.65rem; background-color: #d97706 !important; color: white;">DR</span>
                <span class="text-secondary fw-semibold">Draft</span>
            </div>
            <i class="bi bi-chevron-right text-muted opacity-50 me-2" style="font-size: 0.7rem;"></i>
            <div class="d-flex align-items-center gap-1 me-2">
                <span class="badge" style="font-size: 0.65rem; background-color: #0284c7 !important; color: white;">AJ</span>
                <span class="text-secondary fw-semibold">Diajukan</span>
            </div>
            <i class="bi bi-chevron-right text-muted opacity-50 me-2" style="font-size: 0.7rem;"></i>
            <div class="d-flex align-items-center gap-1 me-2">
                <span class="badge" style="font-size: 0.65rem; background-color: #7c3aed !important; color: white;">RV</span>
                <span class="text-secondary fw-semibold">Direview</span>
            </div>
            <i class="bi bi-chevron-right text-muted opacity-50 me-2" style="font-size: 0.7rem;"></i>
            <div class="d-flex align-items-center gap-1">
                <span class="badge" style="font-size: 0.65rem; background-color: #16a34a !important; color: white;">OK</span>
                <span class="text-secondary fw-semibold">Selesai</span>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;">
                    <tr>
                        <th class="ps-4 py-3">Proposal & Skema</th>
                        <th class="py-3">Ketua Pengusul</th>
                        <th class="py-3">Status Terkini</th>
                        <th class="py-3">Waktu SLA</th>
                        <th class="py-3">Alur Riwayat</th>
                        <th class="pe-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($proposals as $prop)
                        @php
                            // Calculate SLA
                            $latestLog = $prop->logStatus->last();
                            $slaText = null;
                            $slaPercent = 0;
                            $slaBadgeColor = '#475569';

                            if ($latestLog) {
                                $logTime = \Carbon\Carbon::parse($latestLog->created_at);
                                if (!in_array($prop->status, ['DISETUJUI', 'DITOLAK', 'SELESAI'])) {
                                    $diff = $logTime->diff(\Carbon\Carbon::now());
                                    $days = $diff->days;
                                    
                                    // Let's assume standard response SLA threshold is 7 days
                                    $slaPercent = min(100, round(($days / 7) * 100));
                                    $slaBadgeColor = $days > 5 ? '#dc2626' : ($days > 3 ? '#d97706' : '#16a34a');

                                    $parts = [];
                                    if ($diff->y > 0) $parts[] = $diff->y . ' thn';
                                    if ($diff->m > 0) $parts[] = $diff->m . ' bln';
                                    if ($diff->d > 0) $parts[] = $diff->d . ' hari';
                                    if ($diff->h > 0) $parts[] = $diff->h . ' jam';
                                    $slaText = empty($parts) ? 'Baru saja' : implode(' ', array_slice($parts, 0, 2));
                                } else {
                                    // Completed Total Cycle SLA
                                    $diff = \Carbon\Carbon::parse($prop->created_at)->diff($logTime);
                                    $parts = [];
                                    if ($diff->y > 0) $parts[] = $diff->y . ' thn';
                                    if ($diff->m > 0) $parts[] = $diff->m . ' bln';
                                    if ($diff->d > 0) $parts[] = $diff->d . ' hari';
                                    if ($diff->h > 0) $parts[] = $diff->h . ' jam';
                                    $slaText = empty($parts) ? '-' : implode(' ', array_slice($parts, 0, 2));
                                    $slaPercent = 100;
                                    $slaBadgeColor = '#1e3a8a';
                                }
                            } else {
                                // Fallback
                                $startTime = \Carbon\Carbon::parse($prop->created_at);
                                $endTime = !in_array($prop->status, ['DISETUJUI', 'DITOLAK', 'SELESAI']) ? \Carbon\Carbon::now() : \Carbon\Carbon::parse($prop->updated_at);
                                $diff = $startTime->diff($endTime);
                                $days = $diff->days;

                                $slaPercent = !in_array($prop->status, ['DISETUJUI', 'DITOLAK', 'SELESAI']) ? min(100, round(($days / 7) * 100)) : 100;
                                $slaBadgeColor = !in_array($prop->status, ['DISETUJUI', 'DITOLAK', 'SELESAI']) ? ($days > 5 ? '#dc2626' : ($days > 3 ? '#d97706' : '#16a34a')) : '#1e3a8a';

                                $parts = [];
                                if ($diff->y > 0) $parts[] = $diff->y . ' thn';
                                if ($diff->m > 0) $parts[] = $diff->m . ' bln';
                                if ($diff->d > 0) $parts[] = $diff->d . ' hari';
                                if ($diff->h > 0) $parts[] = $diff->h . ' jam';
                                $slaText = empty($parts) ? '-' : implode(' ', array_slice($parts, 0, 2));
                            }

                            // Current Status Style
                            $badge = 'secondary';
                            if ($prop->status == 'DIAJUKAN') $badge = 'info text-dark';
                            if ($prop->status == 'DIREVIEW') $badge = 'warning text-dark';
                            if ($prop->status == 'DISETUJUI') $badge = 'success';
                            if ($prop->status == 'DITOLAK') $badge = 'danger';
                            if ($prop->status == 'DIKEMBALIKAN') $badge = 'secondary';
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-primary">{{ Str::limit($prop->judul, 70) }}</div>
                                <div class="text-muted mt-1" style="font-size:.75rem;">
                                    Kode: <strong>{{ $prop->kode_proposal }}</strong> | Skema: <strong>{{ $prop->skema->nama_skema ?? '-' }}</strong>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $prop->ketua->nama_lengkap ?? '-' }}</div>
                                <div class="text-muted" style="font-size:.75rem;">NIDN: {{ $prop->ketua->nidn ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $badge }}" style="font-size: 0.75rem; letter-spacing: 0.02em;">{{ $prop->status }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="font-size: 0.85rem; font-weight: 700; color: {{ $slaBadgeColor }};">
                                        {{ $slaText }}
                                    </div>
                                </div>
                                <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                    @if(!in_array($prop->status, ['DISETUJUI', 'DITOLAK', 'SELESAI']))
                                        <i class="bi bi-hourglass-split"></i> Masa tunggu aktif
                                    @else
                                        <i class="bi bi-check2-all text-success"></i> Siklus rampung
                                    @endif
                                </div>
                            </td>
                            <td>
                                {{-- Inline mini steps visualizer --}}
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge {{ $prop->created_at ? 'bg-success' : 'bg-light text-muted border' }}" 
                                          data-bs-toggle="tooltip" 
                                          data-bs-placement="top" 
                                          title="DRAFT: Draf awal proposal dibuat oleh Dosen ({{ $prop->created_at ? $prop->created_at->format('d M Y H:i') : '-' }})" 
                                          style="font-size: 0.65rem; cursor: help;">
                                        DR
                                    </span>
                                    <i class="bi bi-chevron-right text-muted" style="font-size: 0.6rem;"></i>
                                    <span class="badge {{ $prop->tanggal_submit ? 'bg-success' : 'bg-light text-muted border' }}" 
                                          data-bs-toggle="tooltip" 
                                          data-bs-placement="top" 
                                          title="DIAJUKAN: Proposal resmi disubmit ke LPPM ({{ $prop->tanggal_submit ? \Carbon\Carbon::parse($prop->tanggal_submit)->format('d M Y H:i') : 'Belum disubmit' }})" 
                                          style="font-size: 0.65rem; cursor: help;">
                                        AJ
                                    </span>
                                    <i class="bi bi-chevron-right text-muted" style="font-size: 0.6rem;"></i>
                                    @php
                                        $reviewerAssigned = $prop->reviewerPenugasan->isNotEmpty();
                                        $reviewerNames = $reviewerAssigned ? $prop->reviewerPenugasan->map(fn($p) => $p->reviewer->nama_lengkap ?? '-')->implode(', ') : '';
                                        $isReviewed = in_array($prop->status, ['DIREVIEW', 'DISETUJUI', 'DITOLAK', 'DIKEMBALIKAN']);
                                    @endphp
                                    <span class="badge {{ $isReviewed ? 'bg-success' : 'bg-light text-muted border' }}" 
                                          data-bs-toggle="tooltip" 
                                          data-bs-placement="top" 
                                          title="DIREVIEW: Reviewer ditugaskan & menilai proposal {{ $reviewerAssigned ? '(' . $reviewerNames . ')' : '(Belum ditugaskan)' }}" 
                                          style="font-size: 0.65rem; cursor: help;">
                                        RV
                                    </span>
                                    <i class="bi bi-chevron-right text-muted" style="font-size: 0.6rem;"></i>
                                    @php
                                        $isCompleted = in_array($prop->status, ['DISETUJUI', 'DITOLAK']);
                                        $completionDate = $isCompleted ? ($prop->logStatus->first(fn($l) => in_array($l->status_baru, ['DISETUJUI', 'DITOLAK']))->created_at ?? $prop->updated_at) : null;
                                        $completionTitle = "OK: Keputusan Akhir LPPM " . ($isCompleted ? '(' . $prop->status . ' pada ' . \Carbon\Carbon::parse($completionDate)->format('d M Y H:i') . ')' : '(Belum diputuskan)');
                                    @endphp
                                    <span class="badge {{ $isCompleted ? 'bg-success' : 'bg-light text-muted border' }}" 
                                          data-bs-toggle="tooltip" 
                                          data-bs-placement="top" 
                                          title="{{ $completionTitle }}" 
                                          style="font-size: 0.65rem; cursor: help;">
                                        OK
                                    </span>
                                </div>
                            </td>
                            <td class="pe-4 text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#slaHistoryModal-{{ $prop->id_proposal }}">
                                    <i class="bi bi-clock-history me-1"></i> Detail SLA
                                </button>

                                <!-- SLA & Timeline Modal -->
                                <div class="modal fade text-start" id="slaHistoryModal-{{ $prop->id_proposal }}" tabindex="-1" aria-hidden="true">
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

                                                        // Ensure DIAJUKAN exists if it has a submit date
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

                                                        // Ensure terminal log exists if it has a terminal status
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
                            <td colspan="6" class="text-center p-4 text-muted">
                                <i class="bi bi-stopwatch fs-2 d-block mb-2"></i>
                                Tidak ada data usulan untuk monitoring SLA
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($proposals->hasPages())
        <div class="card-footer bg-white border-top p-3">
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
</script>
@endpush
