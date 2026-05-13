@extends('layouts.admin')
@section('title', 'Dashboard Keuangan')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pencairan Dana</li>
@endsection

@section('content')
{{-- Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius:15px;">
            <div class="card-body p-4 bg-primary text-white position-relative">
                <i class="bi bi-wallet2 position-absolute end-0 bottom-0 opacity-25" style="font-size: 5rem; margin-right: -10px; margin-bottom: -10px;"></i>
                <h6 class="text-uppercase fw-bold opacity-75 mb-1" style="font-size: .75rem;">Total Dana Hibah Disetujui</h6>
                <h3 class="fw-bold mb-0">Rp {{ number_format($stats['total_hibah'], 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius:15px;">
            <div class="card-body p-4 bg-success text-white position-relative">
                <i class="bi bi-cash-coin position-absolute end-0 bottom-0 opacity-25" style="font-size: 5rem; margin-right: -10px; margin-bottom: -10px;"></i>
                <h6 class="text-uppercase fw-bold opacity-75 mb-1" style="font-size: .75rem;">Total Dana Tersalurkan</h6>
                <h3 class="fw-bold mb-0">Rp {{ number_format($stats['total_cair'], 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius:15px;">
            <div class="card-body p-4 bg-warning text-dark position-relative">
                <i class="bi bi-hourglass-split position-absolute end-0 bottom-0 opacity-25" style="font-size: 5rem; margin-right: -10px; margin-bottom: -10px;"></i>
                <h6 class="text-uppercase fw-bold opacity-75 mb-1" style="font-size: .75rem;">Sisa Dana Belum Cair</h6>
                <h3 class="fw-bold mb-0">Rp {{ number_format($stats['sisa'], 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Search --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-3">
        <form action="{{ route('keuangan.dashboard') }}" method="GET" class="row g-2">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul proposal atau ketua..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis (Penelitian & PkM)</option>
                    <option value="PENELITIAN" {{ request('jenis') == 'PENELITIAN' ? 'selected' : '' }}>Penelitian</option>
                    <option value="PENGABDIAN" {{ request('jenis') == 'PENGABDIAN' ? 'selected' : '' }}>Pengabdian (PkM)</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('keuangan.dashboard') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-4">
        <h5 class="mb-0 fw-bold"><i class="bi bi-cash-stack me-2 text-primary"></i>Daftar Pencairan Dana</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr style="font-size: .8rem; text-transform: uppercase; letter-spacing: .05em;">
                        <th class="ps-4">Proposal</th>
                        <th>Ketua & Unit</th>
                        <th>Total RAB</th>
                        <th class="text-center">Termin I (70%)</th>
                        <th class="text-center">Termin II (30%)</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proposals as $prop)
                    @php
                        $termin1 = $prop->pencairan->where('termin', 1)->first();
                        $termin2 = $prop->pencairan->where('termin', 2)->first();
                        $totalRab = $prop->rab->sum('total');
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold" style="font-size:.85rem; max-width:300px; color: #1e293b;">{{ $prop->judul }}</div>
                            <span class="badge bg-light text-dark border mt-1" style="font-size: .7rem;">{{ $prop->skema->nama_skema ?? '-' }}</span>
                        </td>
                        <td style="font-size:.85rem;">
                            <div class="fw-bold">{{ $prop->ketua->nama_lengkap ?? '-' }}</div>
                            <div class="text-muted small">{{ $prop->ketua->unitKerja->nama_unit ?? '-' }}</div>
                        </td>
                        <td class="fw-bold text-primary" style="font-size:.85rem;">Rp {{ number_format($totalRab, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($termin1)
                                <div class="badge bg-success mb-1">Rp {{ number_format($termin1->jumlah, 0, ',', '.') }}</div>
                                <div style="font-size:.7rem;color:#64748b;">{{ \Carbon\Carbon::parse($termin1->tanggal)->format('d/m/Y') }}</div>
                                @if($termin1->file_bukti)
                                    <a href="{{ asset('storage/' . $termin1->file_bukti) }}" target="_blank" class="text-primary small d-block mt-1 text-decoration-none">
                                        <i class="bi bi-file-earmark-check"></i> Bukti
                                    </a>
                                @endif
                            @else
                                <span class="badge bg-secondary opacity-50">Belum Cair</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($termin2)
                                <div class="badge bg-success mb-1">Rp {{ number_format($termin2->jumlah, 0, ',', '.') }}</div>
                                <div style="font-size:.7rem;color:#64748b;">{{ \Carbon\Carbon::parse($termin2->tanggal)->format('d/m/Y') }}</div>
                                @if($termin2->file_bukti)
                                    <a href="{{ asset('storage/' . $termin2->file_bukti) }}" target="_blank" class="text-primary small d-block mt-1 text-decoration-none">
                                        <i class="bi bi-file-earmark-check"></i> Bukti
                                    </a>
                                @endif
                            @else
                                <span class="badge bg-secondary opacity-50">Belum Cair</span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            @if(!$termin1 || !$termin2)
                            <button class="btn btn-sm btn-primary px-3 shadow-sm" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalCairkan{{ $prop->id_proposal }}">
                                <i class="bi bi-cash-coin me-1"></i> Cairkan
                            </button>

                            {{-- Modal Pencairan --}}
                            <div class="modal fade" id="modalCairkan{{ $prop->id_proposal }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('keuangan.cairkan', $prop->id_proposal) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-primary text-white">
                                                <h6 class="modal-title fw-bold"><i class="bi bi-cash me-2"></i>Pencairan Dana Hibah</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4 text-start">
                                                <h6 class="fw-bold mb-3" style="font-size: .9rem;">{{ $prop->judul }}</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Pilih Termin Pencairan <span class="text-danger">*</span></label>
                                                        <select name="termin" class="form-select" required onchange="updateSuggestedAmount(this, {{ $totalRab }}, {{ $prop->id_proposal }})">
                                                            <option value="">-- Pilih Termin --</option>
                                                            @if(!$termin1)<option value="1">Termin I (70%)</option>@endif
                                                            @if($termin1 && !$termin2)<option value="2">Termin II (30%)</option>@endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Jumlah Dana (Rp) <span class="text-danger">*</span></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-light fw-bold">Rp</span>
                                                            <input type="number" name="jumlah" id="jumlah_{{ $prop->id_proposal }}" class="form-control" required>
                                                        </div>
                                                        <small class="text-muted">Total RAB: Rp {{ number_format($totalRab, 0, ',', '.') }}</small>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Tanggal Transfer <span class="text-danger">*</span></label>
                                                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Upload Bukti Transfer (PDF/JPG)</label>
                                                        <input type="file" name="file_bukti" class="form-control" accept="image/*,application/pdf">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-bold small">Keterangan Tambahan</label>
                                                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Transfer via Bank Mandiri No. Ref 123..."></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm">Simpan Pencairan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @else
                                <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center p-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>Belum ada data proposal atau filter tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($proposals->hasPages())
    <div class="card-footer bg-white p-3 d-flex justify-content-end">{{ $proposals->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function updateSuggestedAmount(select, totalRab, id) {
        const input = document.getElementById('jumlah_' + id);
        if (select.value == '1') {
            input.value = Math.round(totalRab * 0.7);
        } else if (select.value == '2') {
            input.value = Math.round(totalRab * 0.3);
        } else {
            input.value = '';
        }
    }
</script>
@endpush
