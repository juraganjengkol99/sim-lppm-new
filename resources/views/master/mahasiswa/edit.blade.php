@extends('layouts.admin')

@section('title', 'Edit Mahasiswa')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route('master.mahasiswa.index') }}">Mahasiswa</a></li>
    <li class="breadcrumb-item active">Edit Data</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Formulir Edit Mahasiswa</h5>
            </div>
            
            <form action="{{ route('master.mahasiswa.update', $mahasiswa->id_mahasiswa) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">NIM <span class="text-danger">*</span></label>
                            <input type="text" name="nim" class="form-control @error('nim') is-invalid @enderror" value="{{ old('nim', $mahasiswa->nim) }}" required>
                            @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-8">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap', $mahasiswa->nama_lengkap) }}" required>
                            @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Program Studi <span class="text-danger">*</span></label>
                            <select name="id_unit" class="form-select @error('id_unit') is-invalid @enderror" required>
                                <option value="">-- Pilih Prodi --</option>
                                @foreach($unitKerjas as $unit)
                                    <option value="{{ $unit->id_unit }}" {{ old('id_unit', $mahasiswa->id_unit) == $unit->id_unit ? 'selected' : '' }}>
                                        {{ $unit->nama_unit }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Angkatan</label>
                            <input type="number" name="tahun_angkatan" class="form-control @error('tahun_angkatan') is-invalid @enderror" value="{{ old('tahun_angkatan', $mahasiswa->tahun_angkatan) }}" min="2000" max="{{ date('Y') + 1 }}">
                            @error('tahun_angkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $mahasiswa->email) }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">No HP/WA</label>
                            <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $mahasiswa->no_hp) }}">
                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12 mt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_aktif" id="isAktifSwitch" value="1" {{ old('is_aktif', $mahasiswa->is_aktif) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold ms-1" style="color:#1e293b;font-size:.9rem;" for="isAktifSwitch">Status Aktif Mahasiswa</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
                    <a href="{{ route('master.mahasiswa.index') }}" class="btn btn-secondary" style="border-radius:8px;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
