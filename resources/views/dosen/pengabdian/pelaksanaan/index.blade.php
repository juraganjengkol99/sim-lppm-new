@extends('layouts.admin')

@section('title', 'Pelaksanaan & Pelaporan')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pelaksanaan</li>
@endsection

@section('content')
<div class="alert alert-info border-0 shadow-sm" style="border-radius:8px;">
    <i class="bi bi-info-circle-fill me-2"></i>
    Menu ini menampilkan daftar proposal Anda yang telah disetujui (didanai). Silakan klik tombol <strong>Logbook</strong> untuk mengisi catatan harian penelitian Anda.
</div>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;"><i class="bi bi-journal-check me-2 text-primary"></i>Daftar Proposal Berjalan</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;">
                    <tr>
                        <th class="ps-4 py-3">Proposal</th>
                        <th class="py-3">Tahun Pelaksanaan</th>
                        <th class="py-3">Skema</th>
                        <th class="pe-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($proposals as $prop)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-primary">{{ $prop->judul }}</div>
                                <div class="text-muted" style="font-size:.75rem;">
                                    Kode: {{ $prop->kode_proposal }} | 
                                    @if($prop->id_ketua == Auth::user()->id_dosen)
                                        <span class="badge bg-primary rounded-pill" style="font-size:.7rem;">Ketua</span>
                                    @else
                                        <span class="badge bg-info text-dark rounded-pill" style="font-size:.7rem;">Anggota</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $prop->tahun_pelaksanaan }}</td>
                            <td>{{ $prop->skema->nama_skema ?? '-' }}</td>
                            <td class="pe-4 text-center">
                                <a href="{{ route('dosen.pengabdian.pelaksanaan.logbook', $prop->id_proposal) }}" class="btn btn-sm btn-primary mb-1" style="border-radius:6px;">
                                    <i class="bi bi-journal-text me-1"></i> Logbook
                                </a>
                                <a href="{{ route('dosen.pengabdian.pelaksanaan.laporan-akhir', $prop->id_proposal) }}" class="btn btn-sm btn-success mb-1" style="border-radius:6px;">
                                    <i class="bi bi-flag-fill me-1"></i> Laporan Akhir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x fs-1 d-block mb-2 text-black-50"></i>
                                Belum ada proposal yang disetujui untuk dilaksanakan.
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
