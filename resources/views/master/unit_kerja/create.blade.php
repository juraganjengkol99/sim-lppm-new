@extends('layouts.admin')

@section('title', 'Tambah Unit Kerja')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route('master.unit-kerja.index') }}">Unit Kerja</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Formulir Tambah Unit Kerja</h5>
            </div>
            
            <form action="{{ route('master.unit-kerja.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Kode Unit <span class="text-danger">*</span></label>
                            <input type="text" name="kode_unit" class="form-control @error('kode_unit') is-invalid @enderror" value="{{ old('kode_unit') }}" placeholder="Contoh: FICT" required>
                            @error('kode_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-8">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Unit Kerja <span class="text-danger">*</span></label>
                            <input type="text" name="nama_unit" class="form-control @error('nama_unit') is-invalid @enderror" value="{{ old('nama_unit') }}" placeholder="Contoh: Fakultas Ilmu Komputer & TI" required>
                            @error('nama_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Jenis Unit <span class="text-danger">*</span></label>
                            <select name="jenis_unit" class="form-select @error('jenis_unit') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="UNIVERSITAS" {{ old('jenis_unit') == 'UNIVERSITAS' ? 'selected' : '' }}>Universitas</option>
                                <option value="FAKULTAS" {{ old('jenis_unit') == 'FAKULTAS' ? 'selected' : '' }}>Fakultas</option>
                                <option value="PRODI" {{ old('jenis_unit') == 'PRODI' ? 'selected' : '' }}>Program Studi (Prodi)</option>
                                <option value="LEMBAGA" {{ old('jenis_unit') == 'LEMBAGA' ? 'selected' : '' }}>Lembaga / Biro</option>
                                <option value="UNIT" {{ old('jenis_unit') == 'UNIT' ? 'selected' : '' }}>Unit Lainnya</option>
                            </select>
                            @error('jenis_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Unit Kerja Induk (Opsional)</label>
                            <select name="id_unit_induk" class="form-select @error('id_unit_induk') is-invalid @enderror">
                                <option value="">-- Tanpa Induk --</option>
                                @foreach($indukUnits as $induk)
                                    <option value="{{ $induk->id_unit }}" {{ old('id_unit_induk') == $induk->id_unit ? 'selected' : '' }}>
                                        {{ $induk->nama_unit }} ({{ $induk->jenis_unit }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size:.75rem;">Pilih induk jika ini adalah Prodi dari Fakultas tertentu.</small>
                            @error('id_unit_induk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 mt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_aktif" id="isAktifSwitch" value="1" {{ old('is_aktif', '1') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold ms-1" style="color:#1e293b;font-size:.9rem;" for="isAktifSwitch">Status Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
                    <a href="{{ route('master.unit-kerja.index') }}" class="btn btn-secondary" style="border-radius:8px;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-save me-1"></i> Simpan Data</button>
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
                    <li class="mb-2"><strong>Kode Unit</strong> harus unik. Disarankan menggunakan singkatan resmi (contoh: FICT, FEB, D3-TI).</li>
                    <li class="mb-2"><strong>Unit Induk</strong> digunakan untuk membuat hierarki. Misalnya, Prodi Teknik Informatika memiliki Induk yaitu Fakultas Ilmu Komputer.</li>
                    <li>Jika unit tidak beroperasi lagi, Anda bisa mematikan <strong>Status Aktif</strong> tanpa perlu menghapus datanya.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
