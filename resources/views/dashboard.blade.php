@extends('layouts.admin')

@section('title', 'Dashboard Eksekutif')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- Welcome Banner --}}
<div class="mb-4 p-4 rounded-3 position-relative overflow-hidden shadow-sm"
    style="background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: #fff;">
    <div class="position-relative" style="z-index: 1;">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div style="width: 52px; height: 52px; background: rgba(255, 255, 255, 0.2); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
                <i class="bi bi-person-fill"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-bold" style="font-size: 1.2rem;">Selamat datang, {{ Auth::user()->nama_lengkap }}!</h4>
                <p class="mb-0 opacity-75" style="font-size: 0.85rem;">
                    <span class="badge rounded-pill" style="background: rgba(255, 255, 255, 0.25); font-size: 0.7rem;">{{ Auth::user()->role }}</span>
                    &nbsp;&bull;&nbsp; {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                </p>
            </div>
        </div>
    </div>
    <div style="position: absolute; top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.08); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -50px; right: 100px; width: 200px; height: 200px; background: rgba(255, 255, 255, 0.05); border-radius: 50%;"></div>
</div>

{{-- Stats Cards (KPI) --}}
<div class="row g-3 mb-4">
    {{-- Total Usulan --}}
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div style="width: 42px; height: 42px; background: rgba(var(--primary-rgb, 59, 130, 246), 0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.1rem;">
                        <i class="bi bi-files"></i>
                    </div>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: #1e293b; line-height: 1;">
                    {{ number_format($totalProposal ?? 0) }}
                </div>
                <div style="font-size: 0.78rem; color: #64748b; margin-top: 0.25rem; font-weight: 500;">Total Proposal Masuk</div>
            </div>
            <div style="height: 3px; background: linear-gradient(90deg, var(--primary), var(--primary-light));"></div>
        </div>
    </div>

    {{-- Total Didanai --}}
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div style="width: 42px; height: 42px; background: rgba(34, 197, 94, 0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #22c55e; font-size: 1.1rem;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: #1e293b; line-height: 1;">
                    {{ number_format($totalDidanai ?? 0) }}
                </div>
                <div style="font-size: 0.78rem; color: #64748b; margin-top: 0.25rem; font-weight: 500;">Proposal Didanai</div>
            </div>
            <div style="height: 3px; background: linear-gradient(90deg, #22c55e, #86efac);"></div>
        </div>
    </div>

    {{-- Serapan Dana --}}
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div style="width: 42px; height: 42px; background: rgba(var(--accent-rgb, 245, 158, 11), 0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--accent); font-size: 1.1rem;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
                <div style="font-size: 1.4rem; font-weight: 800; color: #1e293b; line-height: 1;">
                    Rp {{ number_format($totalSerapan ?? 0, 0, ',', '.') }}
                </div>
                <div style="font-size: 0.78rem; color: #64748b; margin-top: 0.25rem; font-weight: 500;">Total Serapan Dana</div>
            </div>
            <div style="height: 3px; background: linear-gradient(90deg, var(--accent), #fcd34d);"></div>
        </div>
    </div>

    {{-- Luaran Terpublikasi --}}
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div style="width: 42px; height: 42px; background: rgba(139, 92, 246, 0.12); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #8b5cf6; font-size: 1.1rem;">
                        <i class="bi bi-award-fill"></i>
                    </div>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: #1e293b; line-height: 1;">
                    {{ number_format($totalLuaran ?? 0) }}
                </div>
                <div style="font-size: 0.78rem; color: #64748b; margin-top: 0.25rem; font-weight: 500;">Luaran Terpublikasi</div>
            </div>
            <div style="height: 3px; background: linear-gradient(90deg, #8b5cf6, #a78bfa);"></div>
        </div>
    </div>
</div>

{{-- Visualisasi Grafis --}}
<div class="row g-3 mb-4">
    <!-- Bar Chart -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="mb-0 fw-bold" style="color:#1e293b;"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Tren Proposal per Tahun</h6>
            </div>
            <div class="card-body p-3">
                <canvas id="barChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Pie Chart -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="mb-0 fw-bold" style="color:#1e293b;"><i class="bi bi-pie-chart-fill me-2 text-success"></i>Distribusi Status Proposal</h6>
            </div>
            <div class="card-body p-3 d-flex justify-content-center align-items-center">
                <div style="width: 100%; max-width: 250px;">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Data Bar Chart
        var ctxBar = document.getElementById('barChart').getContext('2d');
        var barChart = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartTahun['labels']) !!},
                datasets: [
                    {
                        label: 'Penelitian',
                        data: {!! json_encode($chartTahun['penelitian']) !!},
                        backgroundColor: 'rgba(59, 130, 246, 0.8)',
                        borderColor: 'rgb(37, 99, 235)',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Pengabdian (PkM)',
                        data: {!! json_encode($chartTahun['pengabdian']) !!},
                        backgroundColor: 'rgba(245, 158, 11, 0.8)',
                        borderColor: 'rgb(217, 119, 6)',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // Data Pie Chart
        var ctxPie = document.getElementById('pieChart').getContext('2d');
        var pieChart = new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartStatus['labels']) !!},
                datasets: [{
                    data: {!! json_encode($chartStatus['data']) !!},
                    backgroundColor: [
                        '#94a3b8', // DRAFT
                        '#3b82f6', // DIAJUKAN
                        '#8b5cf6', // DIREVIEW
                        '#22c55e', // DISETUJUI
                        '#ef4444', // DITOLAK
                        '#f59e0b', // DIKEMBALIKAN
                    ],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                },
                cutout: '60%'
            }
        });
    });
</script>

@endsection
