@extends('layouts.admin')

@section('title', 'Penugasan Reviewer')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Penugasan Review</li>
@endsection

@section('content')
<div class="alert alert-warning border-0 shadow-sm" style="border-radius:8px;">
    <i class="bi bi-star-fill text-warning me-2" style="text-shadow: 0 0 5px rgba(255,193,7,0.5);"></i>
    <strong>Halo, Reviewer!</strong> Berikut adalah daftar proposal yang ditugaskan kepada Anda untuk dievaluasi.
</div>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;"><i class="bi bi-list-task me-2 text-primary"></i>Daftar Proposal Menunggu Review</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;">
                    <tr>
                        <th class="ps-4 py-3">Proposal & Ketua</th>
                        <th class="py-3">Tanggal Penugasan</th>
                        <th class="py-3">Batas Review</th>
                        <th class="py-3">Status Review</th>
                        <th class="pe-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($penugasans as $tugas)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-primary">{{ $tugas->proposal->judul }}</div>
                                <div class="text-muted" style="font-size:.75rem;">
                                    Ketua: {{ $tugas->proposal->ketua->nama_lengkap ?? '-' }} | Skema: {{ $tugas->proposal->skema->nama_skema ?? '-' }}
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($tugas->tanggal_tugas)->format('d M Y') }}</td>
                            <td>
                                @php
                                    $isExpired = \Carbon\Carbon::parse($tugas->batas_review)->isPast() && $tugas->status != 'SELESAI';
                                @endphp
                                <span class="{{ $isExpired ? 'text-danger fw-bold' : '' }}">
                                    {{ \Carbon\Carbon::parse($tugas->batas_review)->format('d M Y') }}
                                </span>
                            </td>
                            <td>
                                @if($tugas->status == 'SELESAI')
                                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> SELESAI</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> BELUM</span>
                                @endif
                            </td>
                            <td class="pe-4 text-center">
                                <a href="{{ route('reviewer.penelitian.penugasan.edit', $tugas->id_penugasan) }}" class="btn btn-sm {{ $tugas->status == 'SELESAI' ? 'btn-outline-secondary' : 'btn-primary' }}" style="border-radius:6px;">
                                    @if($tugas->status == 'SELESAI')
                                        <i class="bi bi-eye"></i> Lihat Hasil
                                    @else
                                        <i class="bi bi-pencil-square"></i> Mulai Review
                                    @endif
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-black-50"></i>
                                Belum ada penugasan review untuk Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($penugasans->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $penugasans->links() }}
    </div>
    @endif
</div>
@endsection
