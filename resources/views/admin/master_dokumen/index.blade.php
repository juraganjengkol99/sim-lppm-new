@extends('layouts.admin')

@section('title', 'Master Dokumen LPPM')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Dokumen</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between" style="border-radius: 12px 12px 0 0;">
                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-file-earmark-text me-2"></i>Daftar Master Dokumen & Template</h6>
                <a href="{{ route('master.master-dokumen.create') }}" class="btn btn-primary btn-sm fw-bold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Dokumen
                </a>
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
                                <th>Tanggal Upload</th>
                                <th class="text-center" width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dokumens as $dok)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $dok->nama_dokumen }}</div>
                                    <small class="text-muted"><i class="bi bi-file-earmark-arrow-down me-1"></i> {{ basename($dok->file_path) }}</small>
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
                                <td><span class="small text-muted">{{ Str::limit($dok->keterangan, 50) ?: '-' }}</span></td>
                                <td class="small">{{ $dok->created_at->format('d M Y') }}</td>
                                <td class="text-center pe-4">
                                    <div class="btn-group">
                                        <a href="{{ asset('storage/' . $dok->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success" title="Download">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <a href="{{ route('master.master-dokumen.edit', $dok->id_dokumen) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('master.master-dokumen.destroy', $dok->id_dokumen) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Hapus dokumen ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder2-open fs-1 d-block mb-2 text-black-50"></i>
                                    Belum ada dokumen yang diunggah.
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
