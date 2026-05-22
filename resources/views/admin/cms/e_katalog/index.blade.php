@extends('layouts.admin')

@section('title', 'Manajemen E-Katalog')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Manajemen E-Katalog</li>
@endsection

@section('header-action')
    <a href="{{ route('admin.cms.e-katalog.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Dokumen
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-center" width="5%">No</th>
                                <th class="px-4 py-3" width="35%">Judul Dokumen</th>
                                <th class="px-4 py-3" width="12%">Kategori</th>
                                <th class="px-4 py-3 text-center" width="8%">Tahun</th>
                                <th class="px-4 py-3" width="20%">Fakultas / Prodi</th>
                                <th class="px-4 py-3 text-center" width="10%">Status</th>
                                <th class="px-4 py-3 text-center" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dokumens as $index => $dok)
                            <tr>
                                <td class="px-4 py-3 text-center">{{ $dokumens->firstItem() + $index }}</td>
                                <td class="px-4 py-3">
                                    <h6 class="mb-0 fw-bold">{{ $dok->judul_dokumen }}</h6>
                                    @if($dok->deskripsi)
                                        <small class="text-muted d-block mt-1">{{ Str::limit($dok->deskripsi, 80) }}</small>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="badge bg-secondary">{{ $dok->kategori ?? 'Umum' }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">{{ $dok->tahun ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if($dok->fakultas)
                                        <span class="d-block small fw-bold text-primary">{{ $dok->fakultas->nama_unit }}</span>
                                    @endif
                                    @if($dok->prodi)
                                        <span class="d-block small text-muted">{{ $dok->prodi->nama_unit }}</span>
                                    @endif
                                    @if(!$dok->id_fakultas && !$dok->id_prodi)
                                        <span class="text-muted small italic">Semua Fakultas / Prodi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($dok->is_publik)
                                        <span class="badge bg-success">Publik</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Internal</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        @if($dok->file_path)
                                            <a href="{{ Storage::url($dok->file_path) }}" class="btn btn-sm btn-outline-primary" target="_blank" title="Unduh File">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @endif
                                        @if($dok->url_eksternal)
                                            <a href="{{ $dok->url_eksternal }}" class="btn btn-sm btn-outline-info" target="_blank" title="Buka Tautan">
                                                <i class="bi bi-link-45deg"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.cms.e-katalog.edit', $dok->id_dokumen) }}" class="btn btn-sm btn-info text-white" title="Ubah">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.cms.e-katalog.destroy', $dok->id_dokumen) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x fs-1 d-block mb-3"></i>
                                    Belum ada data dokumen E-Katalog.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer clearfix bg-white">
                {{ $dokumens->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
