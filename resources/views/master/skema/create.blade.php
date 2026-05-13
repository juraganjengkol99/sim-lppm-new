@extends('layouts.admin')

@section('title', 'Tambah Skema')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route('master.skema.index') }}">Skema</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Formulir Tambah Skema</h5>
            </div>
            
            <form action="{{ route('master.skema.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Kode Skema <span class="text-danger">*</span></label>
                            <input type="text" name="kode_skema" class="form-control @error('kode_skema') is-invalid @enderror" value="{{ old('kode_skema') }}" placeholder="Contoh: PDP" required>
                            @error('kode_skema') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-8">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Skema <span class="text-danger">*</span></label>
                            <input type="text" name="nama_skema" class="form-control @error('nama_skema') is-invalid @enderror" value="{{ old('nama_skema') }}" placeholder="Contoh: Penelitian Dosen Pemula" required>
                            @error('nama_skema') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Jenis Skema <span class="text-danger">*</span></label>
                            <select name="jenis_skema" class="form-select @error('jenis_skema') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="PENELITIAN" {{ old('jenis_skema') == 'PENELITIAN' ? 'selected' : '' }}>Penelitian</option>
                                <option value="PENGABDIAN" {{ old('jenis_skema') == 'PENGABDIAN' ? 'selected' : '' }}>Pengabdian Masyarakat</option>
                            </select>
                            @error('jenis_skema') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Deskripsi (Opsional)</label>
                            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3" placeholder="Penjelasan singkat mengenai skema ini...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 mt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_aktif" id="isAktifSwitch" value="1" {{ old('is_aktif', '1') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold ms-1" style="color:#1e293b;font-size:.9rem;" for="isAktifSwitch">Status Aktif (Tersedia untuk pengajuan)</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
                    <a href="{{ route('master.skema.index') }}" class="btn btn-secondary" style="border-radius:8px;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
