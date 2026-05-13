@extends('layouts.admin')

@section('title', 'Template & Dokumen LPPM')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Dokumen</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center" style="border-radius: 12px;">
            <i class="bi bi-info-circle-fill fs-4 me-3"></i>
            <div>
                <h6 class="mb-1 fw-bold">Pusat Unduhan Template & Panduan</h6>
                <p class="mb-0 small">Silakan unduh dokumen di bawah ini sebagai acuan dalam penyusunan usulan penelitian, pengabdian, maupun laporan kegiatan.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-folder-symlink me-2 text-primary"></i>Dokumen Tersedia</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small uppercase fw-bold">
                            <tr>
                                <th class="ps-4" width="50">No</th>
                                <th>Nama Dokumen</th>
                                <th>Kategori</th>
                                <th>Keterangan</th>
                                <th class="text-center" width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dokumens as $dok)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $dok->nama_dokumen }}</div>
                                    <small class="text-muted text-uppercase" style="font-size: .7rem;">
                                        <i class="bi bi-calendar-event me-1"></i> Update: {{ $dok->updated_at->format('d M Y') }}
                                    </small>
                                </td>
                                <td>
                                    @php
                                        $bg = match($dok->kategori) {
                                            'TEMPLATE' => 'primary',
                                            'PANDUAN' => 'info',
                                            'SK' => 'success',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $bg }} rounded-pill">{{ $dok->kategori }}</span>
                                </td>
                                <td><span class="small text-muted">{{ $dok->keterangan ?: '-' }}</span></td>
                                <td class="text-center pe-4">
                                    <a href="{{ asset('storage/' . $dok->file_path) }}" target="_blank" class="btn btn-primary btn-sm fw-bold px-3 shadow-sm" style="border-radius: 8px;">
                                        <i class="bi bi-download me-1"></i> Unduh
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-black-50"></i>
                                    Belum ada dokumen yang tersedia untuk diunduh.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
