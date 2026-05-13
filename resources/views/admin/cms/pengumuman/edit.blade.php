@extends('layouts.admin')

@section('title', 'Edit Pengumuman')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Pengumuman</h1>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="{{ route('admin.cms.pengumuman.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.cms.pengumuman.update', $pengumuman->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Nomor Pengumuman</label>
                                    <input type="text" name="nomor" class="form-control @error('nomor') is-invalid @enderror" value="{{ old('nomor', $pengumuman->nomor) }}" placeholder="Contoh: 123/LPPM/2025">
                                    @error('nomor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Judul Pengumuman <span class="text-danger">*</span></label>
                                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $pengumuman->judul) }}" required>
                                    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konten / Deskripsi <span class="text-danger">*</span></label>
                            <textarea name="konten" id="editor" class="form-control @error('konten') is-invalid @enderror" rows="10">{{ old('konten', $pengumuman->konten) }}</textarea>
                            @error('konten') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">File Lampiran (PDF/DOC/ZIP)</label>
                                @if($pengumuman->file_lampiran)
                                    <div class="mb-2">
                                        <a href="{{ Storage::url($pengumuman->file_lampiran) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-file-earmark-pdf"></i> Lihat File Saat Ini
                                        </a>
                                    </div>
                                @endif
                                <input type="file" name="file_lampiran" class="form-control @error('file_lampiran') is-invalid @enderror">
                                <small class="text-muted">Kosongkan jika tidak ingin merubah file. Max: 5MB.</small>
                                @error('file_lampiran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" role="switch" name="is_publish" id="isPublish" {{ old('is_publish', $pengumuman->is_publish) ? 'checked' : '' }}>
                                    <label class="form-check-label fs-6 mt-1 ms-2" for="isPublish">Publish Pengumuman</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Pengumuman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });
</script>
@endpush
