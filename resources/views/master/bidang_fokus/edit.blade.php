@extends('layouts.admin')

@section('title', 'Edit Bidang Fokus')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route('master.bidang-fokus.index') }}">Bidang Fokus</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Formulir Edit Bidang Fokus</h5>
            </div>
            
            <form action="{{ route('master.bidang-fokus.update', $bidangFokus->id_bidang) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Kode Bidang <span class="text-danger">*</span></label>
                            <input type="text" name="kode_bidang" class="form-control @error('kode_bidang') is-invalid @enderror" value="{{ old('kode_bidang', $bidangFokus->kode_bidang) }}" required>
                            @error('kode_bidang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-8">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Bidang Fokus <span class="text-danger">*</span></label>
                            <input type="text" name="nama_bidang" class="form-control @error('nama_bidang') is-invalid @enderror" value="{{ old('nama_bidang', $bidangFokus->nama_bidang) }}" required>
                            @error('nama_bidang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', $bidangFokus->deskripsi) }}</textarea>
                            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 mt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_aktif" id="isAktifSwitch" value="1" {{ old('is_aktif', $bidangFokus->is_aktif) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold ms-1" style="color:#1e293b;font-size:.9rem;" for="isAktifSwitch">Status Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
                    <a href="{{ route('master.bidang-fokus.index') }}" class="btn btn-secondary" style="border-radius:8px;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius:12px;background:linear-gradient(135deg,#f8fafc,#f1f5f9);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#1e293b;font-size:.9rem;">
                    <i class="bi bi-info-circle-fill me-2 text-primary"></i>Petunjuk Pengisian
                </h6>
                <ul class="text-muted ps-3 mb-0" style="font-size:.85rem;line-height:1.6;">
                    <li class="mb-2"><strong>Kode Bidang</strong> harus bersifat unik. Jika dirubah, pastikan tidak bertabrakan dengan kode bidang fokus lainnya.</li>
                    <li class="mb-2"><strong>Nama Bidang Fokus</strong> diisi dengan deskripsi ringkas cakupan riset/pengabdian.</li>
                    <li>Gunakan tombol toggle <strong>Status Aktif</strong> untuk mengaktifkan atau menonaktifkan bidang fokus tanpa menghapusnya dari database.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
