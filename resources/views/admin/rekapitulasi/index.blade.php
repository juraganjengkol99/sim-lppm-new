@extends('layouts.admin')
@section('title', 'Rekapitulasi & Ekspor Proposal')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Rekapitulasi</li>
@endsection
@section('header-action')
<div class="d-flex gap-2">
    <a href="{{ route('admin.rekapitulasi.pdf') }}" target="_blank" class="btn btn-danger btn-sm fw-bold" style="border-radius:8px;">
        <i class="bi bi-file-pdf me-1"></i> Export PDF
    </a>
    <a href="{{ route('admin.rekapitulasi.excel') }}" class="btn btn-success btn-sm fw-bold" style="border-radius:8px;">
        <i class="bi bi-file-excel me-1"></i> Export Excel
    </a>
</div>
@endsection
@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-4">
        <h5 class="mb-0 fw-bold"><i class="bi bi-table me-2 text-primary"></i>Rekapitulasi Seluruh Proposal</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Judul Proposal</th>
                        <th>Ketua</th>
                        <th>Skema</th>
                        <th>Tahun</th>
                        <th>Total RAB</th>
                        <th>Status</th>
                        <th class="text-center pe-4">PDF SPK</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proposals as $i => $prop)
                    <tr>
                        <td class="ps-4 text-muted" style="font-size:.85rem;">{{ $proposals->firstItem() + $i }}</td>
                        <td style="max-width:300px;font-size:.85rem;">
                            <div class="fw-bold">{{ Str::limit($prop->judul, 60) }}</div>
                            <small class="text-muted">{{ $prop->kode_proposal }}</small>
                        </td>
                        <td style="font-size:.85rem;">{{ $prop->ketua->nama_lengkap ?? '-' }}</td>
                        <td style="font-size:.8rem;">
                            {{ $prop->skema->nama_skema ?? '-' }}
                            <span class="badge {{ $prop->skema->jenis_skema === 'PENGABDIAN' ? 'bg-warning text-dark' : 'bg-primary' }} ms-1" style="font-size:.6rem;">{{ $prop->skema->jenis_skema ?? '' }}</span>
                        </td>
                        <td>{{ $prop->tahun_usulan }}</td>
                        <td style="font-size:.85rem;">Rp {{ number_format($prop->rab->sum('total'), 0, ',', '.') }}</td>
                        <td>
                            @php
                                $badges = ['DRAFT'=>'secondary','DIAJUKAN'=>'primary','DIREVIEW'=>'info','DISETUJUI'=>'success','DITOLAK'=>'danger','DIKEMBALIKAN'=>'warning','SELESAI'=>'dark'];
                                $badge = $badges[$prop->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ $prop->status }}</span>
                        </td>
                        <td class="text-center pe-4">
                            @if(in_array($prop->status, ['DISETUJUI','SELESAI']))
                                <a href="{{ route('admin.proposal.cetak_spk', $prop->id_proposal) }}" target="_blank" class="btn btn-sm btn-outline-danger" style="border-radius:6px;"><i class="bi bi-printer"></i> SPK</a>
                            @else
                                <span class="text-muted" style="font-size:.75rem;">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center p-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada data proposal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($proposals->hasPages())
    <div class="card-footer bg-white p-3">{{ $proposals->links() }}</div>
    @endif
</div>
@endsection
