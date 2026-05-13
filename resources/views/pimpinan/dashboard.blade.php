@extends('layouts.admin')

@section('title', 'Dashboard Eksekutif')

@section('content')

{{-- Welcome Banner --}}
<div class="mb-4 p-4 rounded-4 position-relative overflow-hidden shadow-sm text-white"
    style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 60%, #1e40af 100%);">
    <div class="position-relative" style="z-index: 1;">
        <div class="d-flex align-items-center gap-3 mb-2">
            <div style="width:44px;height:44px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-bar-chart-line-fill fs-4"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">Analitik Eksekutif LPPM</h4>
                <p class="opacity-75 mb-0 small">{{ $pengaturan->nama_institusi ?? 'Universitas Horizon Indonesia' }} — Pemantauan real-time penelitian & pengabdian</p>
            </div>
        </div>
        <div class="d-flex gap-4 mt-3 flex-wrap">
            <div class="text-center">
                <div class="fw-bold fs-4">{{ $stats['approval_rate'] }}%</div>
                <div class="opacity-75" style="font-size:.75rem;">Tingkat Persetujuan</div>
            </div>
            <div class="text-center border-start border-white border-opacity-25 ps-4">
                <div class="fw-bold fs-4">{{ number_format($stats['total_proposal']) }}</div>
                <div class="opacity-75" style="font-size:.75rem;">Total Proposal</div>
            </div>
            <div class="text-center border-start border-white border-opacity-25 ps-4">
                <div class="fw-bold fs-4">Rp {{ number_format($stats['total_dana_cair'] / 1000000, 1) }}Jt</div>
                <div class="opacity-75" style="font-size:.75rem;">Dana Terserap</div>
            </div>
        </div>
    </div>
    <div style="position:absolute;top:-30px;right:-30px;width:200px;height:200px;background:rgba(255,255,255,.04);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-50px;right:80px;width:140px;height:140px;background:rgba(255,255,255,.04);border-radius:50%;"></div>
</div>

{{-- KPI Cards Row 1 --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left: 4px solid #3b82f6 !important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small mb-1">Total Usulan</div>
                        <h3 class="fw-bold mb-0">{{ number_format($stats['total_proposal']) }}</h3>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 p-2 text-primary" style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-journal-text fs-5"></i>
                    </div>
                </div>
                <div class="mt-2 small text-muted">
                    <span class="badge bg-warning text-dark me-1">{{ $stats['total_diajukan'] }}</span> Menunggu
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left: 4px solid #22c55e !important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small mb-1">Disetujui / Didanai</div>
                        <h3 class="fw-bold mb-0 text-success">{{ number_format($stats['total_disetujui']) }}</h3>
                    </div>
                    <div class="rounded-circle bg-success bg-opacity-10 p-2 text-success" style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-check2-circle fs-5"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress" style="height:5px;border-radius:3px;">
                        <div class="progress-bar bg-success" style="width:{{ $stats['approval_rate'] }}%"></div>
                    </div>
                    <small class="text-muted">{{ $stats['approval_rate'] }}% approval rate</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left: 4px solid #6366f1 !important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small mb-1">Dosen Aktif</div>
                        <h3 class="fw-bold mb-0">{{ number_format($stats['total_dosen']) }}</h3>
                    </div>
                    <div class="rounded-circle bg-info bg-opacity-10 p-2 text-info" style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                </div>
                <div class="mt-2 small text-muted">Terdaftar di sistem</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius:14px; border-left: 4px solid #f59e0b !important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small mb-1">Dana Terserap</div>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($stats['total_dana_cair'] / 1000000, 1) }}Jt</h3>
                    </div>
                    <div class="rounded-circle bg-warning bg-opacity-10 p-2 text-warning" style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </div>
                </div>
                <div class="mt-2 small text-muted">Total pencairan hibah</div>
            </div>
        </div>
    </div>
</div>

{{-- Status Summary Cards --}}
<div class="row g-3 mb-4">
    @php
        $statusConfig = [
            'DISETUJUI' => ['color'=>'success','icon'=>'check-circle-fill','label'=>'Disetujui'],
            'DITOLAK'   => ['color'=>'danger','icon'=>'x-circle-fill','label'=>'Ditolak'],
            'DIREVIEW'  => ['color'=>'warning','icon'=>'clock-history','label'=>'Sedang Review'],
            'DIAJUKAN'  => ['color'=>'primary','icon'=>'send-fill','label'=>'Diajukan'],
            'DRAFT'     => ['color'=>'secondary','icon'=>'pencil-square','label'=>'Draft'],
        ];
    @endphp
    @foreach($statusBreakdown as $sb)
    @php $cfg = $statusConfig[$sb->status] ?? ['color'=>'secondary','icon'=>'question-circle','label'=>$sb->status]; @endphp
    <div class="col">
        <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
            <div class="card-body p-3">
                <div class="text-{{ $cfg['color'] }} mb-1"><i class="bi bi-{{ $cfg['icon'] }} fs-4"></i></div>
                <div class="fw-bold fs-5">{{ $sb->total }}</div>
                <div class="text-muted" style="font-size:.75rem;">{{ $cfg['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    {{-- Tren Chart --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius:15px;">
            <div class="card-header bg-white border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Tren Usulan (5 Tahun Terakhir)</h6>
                <span class="badge bg-primary bg-opacity-10 text-primary small px-3 py-2" style="border-radius:20px;">Penelitian & PkM</span>
            </div>
            <div class="card-body p-4">
                <canvas id="trenChart" height="220"></canvas>
            </div>
        </div>
    </div>

    {{-- Jenis Chart --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:15px;">
            <div class="card-header bg-white border-0 p-4 pb-0">
                <h6 class="fw-bold mb-0">Jenis Kegiatan</h6>
            </div>
            <div class="card-body p-4 d-flex flex-column justify-content-center">
                <canvas id="jenisChart"></canvas>
                {{-- Legend --}}
                <div class="mt-3">
                    @foreach($jenisKegiatan as $i => $jk)
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:10px;height:10px;border-radius:50%;background:{{ $i==0?'#3b82f6':'#f59e0b' }};"></div>
                            <span class="small">{{ $jk->jenis_skema }}</span>
                        </div>
                        <span class="fw-bold small">{{ $jk->total }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Top Unit Kerja --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="border-radius:15px;">
            <div class="card-header bg-white border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Performa Unit Kerja</h6>
                <span class="small text-muted">Top Aktif</span>
            </div>
            <div class="card-body p-4">
                @php $maxUnit = $topUnits->max('total') ?: 1; @endphp
                @foreach($topUnits as $i => $unit)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small fw-semibold text-truncate" style="max-width:200px;" title="{{ $unit->nama_unit }}">
                            <span class="badge bg-light text-dark border me-1" style="font-size:.65rem;">{{ $i+1 }}</span>
                            {{ $unit->nama_unit }}
                        </span>
                        <span class="small text-muted ms-2 flex-shrink-0">{{ $unit->total }} Usulan</span>
                    </div>
                    <div class="progress" style="height: 7px; border-radius: 4px;">
                        @php
                            $colors = ['#3b82f6','#22c55e','#f59e0b','#8b5cf6','#ef4444','#06b6d4','#ec4899'];
                        @endphp
                        <div class="progress-bar" style="width:{{ ($unit->total/$maxUnit)*100 }}%;background:{{ $colors[$i % count($colors)] }}"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100" style="border-radius:15px;">
            <div class="card-header bg-white border-0 p-4 pb-2 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Aktivitas Terbaru</h6>
                <a href="{{ route('pimpinan.laporan') }}" class="btn btn-sm btn-outline-primary fw-bold" style="font-size:.75rem;border-radius:8px;">
                    <i class="bi bi-eye me-1"></i>Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div style="max-height:380px;overflow-y:auto;">
                    @php
                        $statusColors = [
                            'DISETUJUI' => 'success',
                            'DITOLAK'   => 'danger',
                            'DIREVIEW'  => 'warning',
                            'DIAJUKAN'  => 'primary',
                            'DRAFT'     => 'secondary',
                        ];
                    @endphp
                    @foreach($recentProposals as $rp)
                    <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom hover-bg" style="transition:.15s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:38px;height:38px;background:rgba(59,130,246,.1)">
                            <i class="bi bi-file-earmark-text text-primary"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate" style="font-size:.85rem;max-width:320px;" title="{{ $rp->judul }}">{{ $rp->judul }}</div>
                            <div class="text-muted" style="font-size:.75rem;">
                                {{ $rp->ketua->nama_lengkap ?? '-' }} &bull;
                                <span class="badge bg-light text-dark border" style="font-size:.6rem;">{{ $rp->skema->jenis_skema ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 text-end">
                            <span class="badge bg-{{ $statusColors[$rp->status] ?? 'secondary' }}" style="font-size:.65rem;">{{ $rp->status }}</span>
                            <div class="text-muted mt-1" style="font-size:.7rem;">{{ $rp->tahun_usulan }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Dana per Unit Kerja --}}
@if($danaPerUnit->count())
<div class="card border-0 shadow-sm mb-4" style="border-radius:15px;">
    <div class="card-header bg-white border-0 p-4 pb-0">
        <h6 class="fw-bold mb-0"><i class="bi bi-cash-coin text-warning me-2"></i>Distribusi Dana per Unit Kerja</h6>
    </div>
    <div class="card-body p-4">
        <canvas id="danaChart" height="100"></canvas>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Tren Chart
    new Chart(document.getElementById('trenChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($trenUsulan->pluck('tahun_usulan')) !!},
            datasets: [{
                label: 'Jumlah Usulan',
                data: {!! json_encode($trenUsulan->pluck('total')) !!},
                backgroundColor: 'rgba(59,130,246,.15)',
                borderColor: '#3b82f6',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color:'rgba(0,0,0,.05)' }, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            }
        }
    });

    // Jenis Chart (Donut)
    new Chart(document.getElementById('jenisChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($jenisKegiatan->pluck('jenis_skema')) !!},
            datasets: [{
                data: {!! json_encode($jenisKegiatan->pluck('total')) !!},
                backgroundColor: ['#3b82f6','#f59e0b','#22c55e','#8b5cf6'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true, cutout: '68%',
            plugins: { legend: { display: false } }
        }
    });

    @if($danaPerUnit->count())
    // Dana per Unit Chart
    new Chart(document.getElementById('danaChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($danaPerUnit->pluck('nama_unit')) !!},
            datasets: [{
                label: 'Dana Terserap (Rp)',
                data: {!! json_encode($danaPerUnit->pluck('total_dana')) !!},
                backgroundColor: ['#3b82f6','#22c55e','#f59e0b','#8b5cf6','#ef4444'],
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => 'Rp ' + (ctx.parsed.x/1000000).toFixed(1) + ' Jt'
                    }
                }
            },
            scales: {
                x: { beginAtZero: true, grid: { color:'rgba(0,0,0,.05)' },
                     ticks: { callback: v => 'Rp '+(v/1000000).toFixed(0)+'Jt' } },
                y: { grid: { display: false } }
            }
        }
    });
    @endif
});
</script>

<style>
.hover-bg:hover { background: #f8faff; }
</style>
@endsection
