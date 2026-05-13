@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route('master.pengguna.index') }}">Pengguna</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css">
    <style>
        .ts-control { border-radius: 8px !important; padding: .5rem .75rem !important; }
    </style>
@endpush

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Formulir Pembuatan Akun Baru</h5>
            </div>
            
            <form action="{{ route('master.pengguna.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 pb-2 border-bottom text-primary"><i class="bi bi-person-lines-fill me-2"></i>Informasi Akun Dasar</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap') }}" required>
                            @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required>
                            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Role / Hak Akses <span class="text-danger">*</span></label>
                            <select name="role" id="roleSelect" class="form-select @error('role') is-invalid @enderror" required onchange="toggleMapping()">
                                <option value="">-- Pilih Role --</option>
                                @foreach(['ADMIN','OPERATOR','DOSEN','REVIEWER','MAHASISWA','KEUANGAN','PIMPINAN'] as $role)
                                    <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                                @endforeach
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 pb-2 border-bottom text-primary"><i class="bi bi-link-45deg me-2"></i>Pemetaan Entitas (Mapping)</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6" id="dosenMapping" style="display:none;">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Link ke Data Dosen</label>
                            <select name="id_dosen" id="dosenSelect" class="form-select @error('id_dosen') is-invalid @enderror">
                                <option value="">-- Pilih Dosen --</option>
                                @foreach($dosens as $d)
                                    <option value="{{ $d->id_dosen }}" 
                                        data-nama="{{ $d->nama_lengkap }}" 
                                        data-email="{{ $d->email }}"
                                        {{ old('id_dosen') == $d->id_dosen ? 'selected' : '' }}>
                                        {{ $d->nidn }} - {{ $d->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size:.7rem;">Wajib jika role adalah DOSEN atau REVIEWER agar bisa dipasangkan dengan NIDN.</small>
                        </div>

                        <div class="col-md-6" id="mahasiswaMapping" style="display:none;">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Link ke Data Mahasiswa</label>
                            <select name="id_mahasiswa" id="mahasiswaSelect" class="form-select @error('id_mahasiswa') is-invalid @enderror">
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach($mahasiswas as $m)
                                    <option value="{{ $m->id_mahasiswa }}" 
                                        data-nama="{{ $m->nama_lengkap }}" 
                                        data-email="{{ $m->email }}"
                                        {{ old('id_mahasiswa') == $m->id_mahasiswa ? 'selected' : '' }}>
                                        {{ $m->nim }} - {{ $m->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size:.7rem;">Wajib jika role adalah MAHASISWA agar data terintegrasi.</small>
                        </div>

                        <div class="col-md-6" id="unitMapping" style="display:none;">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Link ke Unit Kerja</label>
                            <select name="id_unit" class="form-select @error('id_unit') is-invalid @enderror">
                                <option value="">-- Pilih Unit Kerja --</option>
                                @foreach($unitKerjas as $u)
                                    <option value="{{ $u->id_unit }}" {{ old('id_unit') == $u->id_unit ? 'selected' : '' }}>{{ $u->kode_unit }} - {{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size:.7rem;">Jika role PIMPINAN atau OPERATOR untuk membatasi ruang lingkup.</small>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 pb-2 border-bottom text-primary"><i class="bi bi-shield-lock-fill me-2"></i>Keamanan</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="6">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="6">
                        </div>

                        <div class="col-12 mt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_aktif" id="isAktifSwitch" value="1" {{ old('is_aktif', '1') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold ms-1" style="color:#1e293b;font-size:.9rem;" for="isAktifSwitch">Status Aktif (Bisa Login)</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
                    <a href="{{ route('master.pengguna.index') }}" class="btn btn-secondary" style="border-radius:8px;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-save me-1"></i> Buat Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    let tomDosen = null;
    let tomMahasiswa = null;
    let tomUnit = null;

    function initTomSelect() {
        if (document.getElementById('dosenSelect')) {
            tomDosen = new TomSelect('#dosenSelect', {
                create: false,
                sortField: { field: "text", direction: "asc" }
            });
        }
        if (document.getElementById('mahasiswaSelect')) {
            tomMahasiswa = new TomSelect('#mahasiswaSelect', {
                create: false,
                sortField: { field: "text", direction: "asc" }
            });
        }
        if (document.getElementById('id_unit')) {
            tomUnit = new TomSelect('select[name="id_unit"]', {
                create: false
            });
        }
    }

    function toggleMapping() {
        const role = document.getElementById('roleSelect').value;
        const dosenMap = document.getElementById('dosenMapping');
        const mahasiswaMap = document.getElementById('mahasiswaMapping');
        const unitMap = document.getElementById('unitMapping');
        
        // Tampilkan link dosen jika role DOSEN atau REVIEWER
        dosenMap.style.display = (role === 'DOSEN' || role === 'REVIEWER') ? 'block' : 'none';
        
        // Tampilkan link mahasiswa jika role MAHASISWA
        mahasiswaMap.style.display = (role === 'MAHASISWA') ? 'block' : 'none';

        // Tampilkan link unit jika OPERATOR, PIMPINAN, ADMIN
        unitMap.style.display = (role === 'OPERATOR' || role === 'PIMPINAN' || role === 'ADMIN') ? 'block' : 'none';
    }

    function setupAutoFill() {
        const namaInput = document.querySelector('input[name="nama_lengkap"]');
        const emailInput = document.querySelector('input[name="email"]');
        const usernameInput = document.querySelector('input[name="username"]');

        const handleAutoFill = (selectElement) => {
            selectElement.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    const nama = selectedOption.getAttribute('data-nama');
                    const email = selectedOption.getAttribute('data-email');
                    
                    if (!namaInput.value || namaInput.value === '') namaInput.value = nama;
                    if (!emailInput.value || emailInput.value === '') emailInput.value = email;
                    
                    if (!usernameInput.value || usernameInput.value === '') {
                        usernameInput.value = email ? email.split('@')[0] : '';
                    }
                }
            });
        };

        if (document.getElementById('dosenSelect')) handleAutoFill(document.getElementById('dosenSelect'));
        if (document.getElementById('mahasiswaSelect')) handleAutoFill(document.getElementById('mahasiswaSelect'));
    }
    
    // Run on load
    document.addEventListener("DOMContentLoaded", function() {
        toggleMapping();
        initTomSelect();
        setupAutoFill();
    });
</script>
@endpush
