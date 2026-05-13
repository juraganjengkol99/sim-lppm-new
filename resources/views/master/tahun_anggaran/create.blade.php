@extends('layouts.admin')

@section('title', 'Tambah Tahun Anggaran')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route('master.tahun-anggaran.index') }}">Tahun Anggaran</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Formulir Tambah Tahun Anggaran</h5>
            </div>
            
            <form action="{{ route('master.tahun-anggaran.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun <span class="text-danger">*</span></label>
                        <input type="text" name="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun', date('Y').'/'.(date('Y')+1)) }}" required placeholder="Contoh: 2025/2026">
                        @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="2" placeholder="Contoh: Tahun Akademik Ganjil/Genap">{{ old('keterangan') }}</textarea>
                        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_aktif" id="isAktifSwitch" value="1" {{ old('is_aktif', '1') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold ms-1" style="color:#1e293b;font-size:.9rem;" for="isAktifSwitch">Jadikan sebagai Tahun Anggaran Aktif</label>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size:.75rem;">Proposal baru yang diajukan akan secara otomatis masuk ke tahun anggaran yang aktif.</small>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
                    <a href="{{ route('master.tahun-anggaran.index') }}" class="btn btn-secondary" style="border-radius:8px;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
