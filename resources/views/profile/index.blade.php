@extends('layouts.admin')

@section('title', 'Profil Saya')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Profil</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body text-center p-4">
                <div class="position-relative d-inline-block mb-3">
                    @if($user->foto)
                        <img src="{{ asset('storage/' . $user->foto) }}" class="rounded-circle border border-3 border-white shadow-sm" style="width:150px; height:150px; object-fit:cover;" id="profile-preview">
                    @else
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center border border-3 border-white shadow-sm" style="width:150px; height:150px; font-size:4rem; color:white;">
                            {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}
                        </div>
                    @endif
                    <label for="foto-input" class="position-absolute bottom-0 end-0 bg-white rounded-circle p-2 shadow-sm border" style="cursor:pointer;" title="Ubah Foto">
                        <i class="bi bi-camera-fill text-primary"></i>
                    </label>
                </div>
                <h5 class="fw-bold mb-1">{{ $user->nama_lengkap }}</h5>
                <p class="text-muted mb-3">{{ $user->email }}</p>
                <div class="badge bg-{{ $user->role == 'ADMIN' ? 'danger' : ($user->role == 'DOSEN' ? 'primary' : 'info') }} fs-6 px-3 py-2 rounded-pill">
                    {{ $user->role }}
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Akun</h6>
            </div>
            <div class="card-body p-3">
                <div class="mb-2">
                    <small class="text-muted d-block">Username</small>
                    <span class="fw-bold">{{ $user->username }}</span>
                </div>
                <div class="mb-2">
                    <small class="text-muted d-block">Terdaftar Sejak</small>
                    <span class="fw-bold">{{ $user->created_at->format('d F Y') }}</span>
                </div>
                @if($user->isDosen() && $user->dosen)
                <div class="mb-2">
                    <small class="text-muted d-block">Unit Kerja</small>
                    <span class="fw-bold text-primary">{{ $user->dosen->unitKerja->nama_unit ?? '-' }}</span>
                </div>
                @endif
                <div class="mb-0">
                    <small class="text-muted d-block">Status Akun</small>
                    <span class="badge bg-success">Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-gear me-2 text-primary"></i>Pengaturan Profil</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="foto" id="foto-input" class="d-none" onchange="previewImage(this)">
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required>
                            @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nomor WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $user->no_hp) }}">
                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    @if($user->isDosen() && $user->dosen)
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-mortarboard me-2"></i>Data Akademik (Dosen)</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIDN</label>
                            <input type="text" name="nidn" class="form-control" value="{{ old('nidn', $user->dosen->nidn) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIP</label>
                            <input type="text" name="nip" class="form-control" value="{{ old('nip', $user->dosen->nip) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">SINTA ID</label>
                            <input type="text" name="sinta_id" class="form-control" value="{{ old('sinta_id', $user->dosen->sinta_id) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">SCOPUS ID</label>
                            <input type="text" name="scopus_id" class="form-control" value="{{ old('scopus_id', $user->dosen->scopus_id) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Google Scholar ID</label>
                            <input type="text" name="google_scholar_id" class="form-control" value="{{ old('google_scholar_id', $user->dosen->google_scholar_id) }}">
                        </div>
                    </div>
                    @endif

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-danger"><i class="bi bi-shield-lock me-2"></i>Ganti Password</h6>
                    <p class="text-muted small mb-3">Kosongkan jika tidak ingin mengubah password.</p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Password Baru</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 fw-bold" style="border-radius:8px;">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('profile-preview');
                if (preview) {
                    preview.src = e.target.result;
                } else {
                    // If no preview img yet (default avatar), reload page or handle dynamic insert
                    // For now just submit the form to see result
                    input.form.submit();
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
