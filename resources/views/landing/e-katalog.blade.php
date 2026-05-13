@extends('landing.layouts.app')

@section('title', 'E-Katalog Dokumen LPPM')

@section('content')
<div class="bg-primary text-white py-5" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3">E-Katalog Dokumen</h1>
        <p class="lead mb-0">Pusat Informasi dan Unduhan Dokumen Publik LPPM</p>
    </div>
</div>

<div class="container py-5 my-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3" width="5%">No</th>
                            <th class="px-4 py-3" width="15%">Kategori</th>
                            <th class="px-4 py-3" width="40%">Judul Dokumen</th>
                            <th class="px-4 py-3" width="15%">Tahun</th>
                            <th class="px-4 py-3" width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokumens as $index => $dok)
                        <tr>
                            <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                            <td class="px-4 py-3"><span class="badge bg-secondary">{{ $dok->kategori ?? 'Umum' }}</span></td>
                            <td class="px-4 py-3">
                                <h6 class="mb-1 fw-bold">{{ $dok->judul_dokumen }}</h6>
                                @if($dok->deskripsi)
                                    <small class="text-muted">{{ Str::limit($dok->deskripsi, 60) }}</small>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $dok->tahun ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="d-flex gap-2">
                                    @if($dok->file_path)
                                        <a href="{{ Storage::url($dok->file_path) }}" class="btn btn-sm btn-outline-primary rounded-pill" target="_blank">
                                            <i class="bi bi-download"></i> Unduh File
                                        </a>
                                    @endif
                                    @if($dok->url_eksternal)
                                        <a href="{{ $dok->url_eksternal }}" class="btn btn-sm btn-outline-info rounded-pill" target="_blank">
                                            <i class="bi bi-box-arrow-up-right"></i> Buka Tautan
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-3"></i>
                                Belum ada dokumen publik yang tersedia.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
