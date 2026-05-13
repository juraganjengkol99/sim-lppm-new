@extends('layouts.admin')
@section('title', 'Laporan Keuangan')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('keuangan.dashboard') }}">Keuangan</a></li>
    <li class="breadcrumb-item active">Laporan Keuangan</li>
@endsection

@section('content')
<div class="row mb-4 g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius:15px;">
            <div class="card-body p-4 bg-primary text-white position-relative">
                <i class="bi bi-cash-stack position-absolute end-0 bottom-0 opacity-25" style="font-size: 5rem; margin-right: -10px; margin-bottom: -10px;"></i>
                <h6 class="text-uppercase fw-bold opacity-75 mb-1" style="font-size: .75rem;">Total Dana Tersalurkan</h6>
                <h3 class="fw-bold mb-0">Rp {{ number_format($stats['total_pencairan'], 0, ',', '.') }}</h3>
                <p class="mb-0 small mt-2 opacity-75">Berdasarkan filter yang diterapkan</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius:15px;">
            <div class="card-body p-4 bg-success text-white position-relative">
                <i class="bi bi-receipt position-absolute end-0 bottom-0 opacity-25" style="font-size: 5rem; margin-right: -10px; margin-bottom: -10px;"></i>
                <h6 class="text-uppercase fw-bold opacity-75 mb-1" style="font-size: .75rem;">Jumlah Transaksi</h6>
                <h3 class="fw-bold mb-0">{{ $stats['count_transaksi'] }} Transaksi</h3>
                <p class="mb-0 small mt-2 opacity-75">Telah diproses oleh bagian keuangan</p>
            </div>
        </div>
    </div>
</div>

{{-- Filter Card --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <form action="{{ route('keuangan.laporan') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Unit Kerja</label>
                    <select name="id_unit" class="form-select">
                        <option value="">Semua Unit</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id_unit }}" {{ request('id_unit') == $unit->id_unit ? 'selected' : '' }}>{{ $unit->nama_unit }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Jenis Kegiatan</label>
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="PENELITIAN" {{ request('jenis') == 'PENELITIAN' ? 'selected' : '' }}>Penelitian</option>
                        <option value="PENGABDIAN" {{ request('jenis') == 'PENGABDIAN' ? 'selected' : '' }}>Pengabdian (PkM)</option>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                        <i class="bi bi-funnel me-2"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('keuangan.laporan') }}" class="btn btn-outline-secondary px-4">
                        Reset
                    </a>
                    <div class="ms-auto d-flex gap-2">
                        <a href="{{ route('keuangan.laporan.excel', request()->all()) }}" class="btn btn-success px-3 fw-bold shadow-sm">
                            <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
                        </a>
                        <a href="{{ route('keuangan.laporan.pdf', request()->all()) }}" class="btn btn-danger px-3 fw-bold shadow-sm">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Export PDF
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Data Table --}}
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-4">
        <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2 text-primary"></i>Rincian Transaksi Pencairan Dana</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr style="font-size: .75rem; text-transform: uppercase; letter-spacing: .05em;">
                        <th class="ps-4">Tanggal</th>
                        <th>Proposal / Judul</th>
                        <th>Ketua & Unit</th>
                        <th class="text-center">Termin</th>
                        <th class="text-end">Jumlah (Rp)</th>
                        <th class="pe-4 text-center">Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pencairan as $row)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($row->tanggal)->diffForHumans() }}</small>
                        </td>
                        <td>
                            <div class="fw-bold" style="font-size:.85rem; max-width:350px;">{{ $row->proposal->judul }}</div>
                            <span class="badge bg-light text-dark border mt-1" style="font-size: .7rem;">{{ $row->proposal->skema->nama_skema ?? '-' }}</span>
                        </td>
                        <td style="font-size:.85rem;">
                            <div class="fw-bold">{{ $row->proposal->ketua->nama_lengkap ?? '-' }}</div>
                            <div class="text-muted small">{{ $row->proposal->ketua->unitKerja->nama_unit ?? '-' }}</div>
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $row->termin == 1 ? 'bg-info' : 'bg-primary' }}">Termin {{ $row->termin }}</span>
                        </td>
                        <td class="text-end fw-bold text-dark pe-3">
                            Rp {{ number_format($row->jumlah, 0, ',', '.') }}
                        </td>
                        <td class="text-center pe-4">
                            @if($row->file_bukti)
                                <a href="{{ asset('storage/' . $row->file_bukti) }}" target="_blank" class="btn btn-sm btn-outline-primary p-1 px-2" style="border-radius:6px;">
                                    <i class="bi bi-file-earmark-check"></i>
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center p-5 text-muted">
                            <i class="bi bi-search fs-1 d-block mb-3 opacity-25"></i>
                            Tidak ada data pencairan dana yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($pencairan->count() > 0)
                <tfoot class="table-light">
                    <tr>
                        <td colspan="4" class="text-end fw-bold py-3">TOTAL KESELURUHAN:</td>
                        <td class="text-end fw-bold text-primary fs-5 py-3 pe-3">
                            Rp {{ number_format($stats['total_pencairan'], 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
