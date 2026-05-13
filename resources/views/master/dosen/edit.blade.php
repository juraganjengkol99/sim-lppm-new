@extends('layouts.admin')

@section('title', 'Edit Dosen')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route('master.dosen.index') }}">Dosen</a></li>
    <li class="breadcrumb-item active">Edit Data</li>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Formulir Edit Dosen</h5>
    </div>
    
    <form action="{{ route('master.dosen.update', $dosen->id_dosen) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body p-4">
            
            <h6 class="fw-bold mb-3 pb-2 border-bottom text-primary"><i class="bi bi-person-badge me-2"></i>Data Pribadi & Akademik</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">NIDN <span class="text-danger">*</span></label>
                    <input type="text" name="nidn" class="form-control @error('nidn') is-invalid @enderror" value="{{ old('nidn', $dosen->nidn) }}" required>
                    @error('nidn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">NIP / NIK</label>
                    <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $dosen->nip) }}">
                    @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Lengkap (Tanpa Gelar) <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap', $dosen->nama_lengkap) }}" required>
                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Gelar Depan</label>
                    <input type="text" name="gelar_depan" class="form-control @error('gelar_depan') is-invalid @enderror" value="{{ old('gelar_depan', $dosen->gelar_depan) }}" placeholder="Dr., Prof.">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Gelar Belakang</label>
                    <input type="text" name="gelar_belakang" class="form-control @error('gelar_belakang') is-invalid @enderror" value="{{ old('gelar_belakang', $dosen->gelar_belakang) }}" placeholder="S.Kom., M.T.">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Unit Kerja <span class="text-danger">*</span></label>
                    <select name="id_unit" class="form-select @error('id_unit') is-invalid @enderror" required>
                        <option value="">-- Pilih Prodi/Fakultas --</option>
                        @foreach($unitKerjas as $unit)
                            <option value="{{ $unit->id_unit }}" {{ old('id_unit', $dosen->id_unit) == $unit->id_unit ? 'selected' : '' }}>
                                {{ $unit->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $dosen->tempat_lahir) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $dosen->tanggal_lahir ? $dosen->tanggal_lahir->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $dosen->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">No HP/WA</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $dosen->no_hp) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Jabatan Fungsional</label>
                    <select name="jabatan_fungsional" class="form-select">
                        <option value="">-- Pilih --</option>
                        @foreach(['Tenaga Pengajar', 'Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Guru Besar'] as $jf)
                            <option value="{{ $jf }}" {{ old('jabatan_fungsional', $dosen->jabatan_fungsional) == $jf ? 'selected' : '' }}>{{ $jf }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Pendidikan Terakhir</label>
                    <select name="pendidikan_terakhir" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="S1" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir) == 'S1' ? 'selected' : '' }}>S1</option>
                        <option value="S2" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir) == 'S2' ? 'selected' : '' }}>S2</option>
                        <option value="S3" {{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir) == 'S3' ? 'selected' : '' }}>S3</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Status Dosen</label>
                    <div class="mt-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_aktif" id="isAktif" value="1" {{ old('is_aktif', $dosen->is_aktif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isAktif">Aktif Mengajar</label>
                        </div>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-3 pb-2 border-bottom text-primary"><i class="bi bi-bar-chart-fill me-2"></i>Profil Publikasi & Metrik</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">SINTA ID</label>
                    <input type="text" name="sinta_id" class="form-control" value="{{ old('sinta_id', $dosen->sinta_id) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Google Scholar ID</label>
                    <input type="text" name="google_scholar_id" class="form-control" value="{{ old('google_scholar_id', $dosen->google_scholar_id) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Scopus ID</label>
                    <input type="text" name="scopus_id" class="form-control" value="{{ old('scopus_id', $dosen->scopus_id) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">SINTA Score (3 Year)</label>
                    <input type="number" step="0.01" name="sinta_score_3yr" class="form-control" value="{{ old('sinta_score_3yr', $dosen->sinta_score_3yr) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">SINTA Score (Overall)</label>
                    <input type="number" step="0.01" name="sinta_score_overall" class="form-control" value="{{ old('sinta_score_overall', $dosen->sinta_score_overall) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">H-Index</label>
                    <input type="number" name="h_index" class="form-control" value="{{ old('h_index', $dosen->h_index) }}">
                </div>
            </div>

        </div>
        
        <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
            <a href="{{ route('master.dosen.index') }}" class="btn btn-secondary" style="border-radius:8px;">Batal</a>
            <button type="submit" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
