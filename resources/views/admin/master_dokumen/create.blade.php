@extends('layouts.admin')

@section('title', 'Tambah Master Dokumen')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('master.master-dokumen.index') }}">Master Dokumen</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-plus-circle me-2"></i>Unggah Dokumen Baru</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('master.master-dokumen.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Dokumen / Judul <span class="text-danger">*</span></label>
                        <input type="text" name="nama_dokumen" class="form-control @error('nama_dokumen') is-invalid @enderror" value="{{ old('nama_dokumen') }}" placeholder="Contoh: Template Proposal Penelitian 2026" required>
                        @error('nama_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                <option value="TEMPLATE" {{ old('kategori') == 'TEMPLATE' ? 'selected' : '' }}>Template</option>
                                <option value="PANDUAN" {{ old('kategori') == 'PANDUAN' ? 'selected' : '' }}>Panduan</option>
                                <option value="SK" {{ old('kategori') == 'SK' ? 'selected' : '' }}>SK / Surat Keputusan</option>
                                <option value="LAINNYA" {{ old('kategori') == 'LAINNYA' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">File Dokumen <span class="text-danger">*</span></label>
                            <input type="file" name="file_dokumen" class="form-control @error('file_dokumen') is-invalid @enderror" required>
                            <small class="text-muted">Format: PDF, DOC, DOCX, XLS, XLSX (Max 5MB)</small>
                            @error('file_dokumen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Keterangan Tambahan</label>
                        <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3" placeholder="Berikan penjelasan singkat tentang dokumen ini...">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('master.master-dokumen.index') }}" class="btn btn-light fw-bold px-4">Batal</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4">
                            <i class="bi bi-save me-1"></i> Simpan Dokumen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
