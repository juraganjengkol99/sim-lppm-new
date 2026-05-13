@extends('layouts.admin')

@section('title', 'Edit Master Dokumen')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('master.master-dokumen.index') }}">Master Dokumen</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i>Edit Informasi Dokumen</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('master.master-dokumen.update', $dokumen->id_dokumen) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Dokumen / Judul <span class="text-danger">*</span></label>
                        <input type="text" name="nama_dokumen" class="form-control @error('nama_dokumen') is-invalid @enderror" value="{{ old('nama_dokumen', $dokumen->nama_dokumen) }}" required>
                        @error('nama_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                <option value="TEMPLATE" {{ old('kategori', $dokumen->kategori) == 'TEMPLATE' ? 'selected' : '' }}>Template</option>
                                <option value="PANDUAN" {{ old('kategori', $dokumen->kategori) == 'PANDUAN' ? 'selected' : '' }}>Panduan</option>
                                <option value="SK" {{ old('kategori', $dokumen->kategori) == 'SK' ? 'selected' : '' }}>SK / Surat Keputusan</option>
                                <option value="LAINNYA" {{ old('kategori', $dokumen->kategori) == 'LAINNYA' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Update File (Opsional)</label>
                            <input type="file" name="file_dokumen" class="form-control @error('file_dokumen') is-invalid @enderror">
                            <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengganti file.</small>
                            <small class="text-primary fw-bold">File saat ini: {{ basename($dokumen->file_path) }}</small>
                            @error('file_dokumen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Keterangan Tambahan</label>
                        <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan', $dokumen->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('master.master-dokumen.index') }}" class="btn btn-light fw-bold px-4">Batal</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4">
                            <i class="bi bi-save me-1"></i> Update Dokumen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
