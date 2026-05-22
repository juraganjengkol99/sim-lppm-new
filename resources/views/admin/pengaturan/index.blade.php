@extends('layouts.admin')

@section('title', 'Pengaturan Aplikasi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pengaturan Aplikasi</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-primary">
                        <i class="bi bi-gear-fill me-2"></i>Identitas Aplikasi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Aplikasi <span class="text-danger">*</span></label>
                                <input type="text" name="nama_aplikasi" class="form-control @error('nama_aplikasi') is-invalid @enderror" 
                                    value="{{ old('nama_aplikasi', $pengaturan->nama_aplikasi) }}" required>
                                @error('nama_aplikasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Institusi <span class="text-danger">*</span></label>
                                <input type="text" name="nama_institusi" class="form-control @error('nama_institusi') is-invalid @enderror" 
                                    value="{{ old('nama_institusi', $pengaturan->nama_institusi) }}" required>
                                @error('nama_institusi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Versi Aplikasi</label>
                                <input type="text" name="versi_aplikasi" class="form-control @error('versi_aplikasi') is-invalid @enderror" 
                                    value="{{ old('versi_aplikasi', $pengaturan->versi_aplikasi) }}">
                                @error('versi_aplikasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Kontak</label>
                                <input type="email" name="email_kontak" class="form-control @error('email_kontak') is-invalid @enderror" 
                                    value="{{ old('email_kontak', $pengaturan->email_kontak) }}">
                                @error('email_kontak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nomor Telepon</label>
                                <input type="text" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror" 
                                    value="{{ old('no_telp', $pengaturan->no_telp) }}">
                                @error('no_telp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $pengaturan->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fw-bold text-primary">
                                <i class="bi bi-image me-2"></i>Logo & Favicon
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4 text-center">
                                <label class="form-label d-block fw-semibold mb-3">Logo Aplikasi</label>
                                <div class="mb-3">
                                    @if($pengaturan->logo_aplikasi)
                                        <img src="{{ asset('storage/' . $pengaturan->logo_aplikasi) }}" alt="Logo" class="img-thumbnail" style="max-height: 100px;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px; border-radius: 8px;">
                                            <i class="bi bi-image text-muted fs-2"></i>
                                        </div>
                                    @endif
                                </div>
                                <input type="file" name="logo_aplikasi" class="form-control @error('logo_aplikasi') is-invalid @enderror">
                                <small class="text-muted">Format: JPG, PNG, WEBP (Max 2MB)</small>
                                @error('logo_aplikasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <hr>
                            <div class="mb-3 text-center">
                                <label class="form-label d-block fw-semibold mb-3">Favicon</label>
                                <div class="mb-3">
                                    @if($pengaturan->favicon)
                                        <img src="{{ asset('storage/' . $pengaturan->favicon) }}" alt="Favicon" class="img-thumbnail" style="width: 48px; height: 48px;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 48px; height: 48px; border-radius: 4px;">
                                            <i class="bi bi-star text-muted fs-5"></i>
                                        </div>
                                    @endif
                                </div>
                                <input type="file" name="favicon" class="form-control @error('favicon') is-invalid @enderror">
                                <small class="text-muted">Format: ICO, PNG (Max 1MB)</small>
                                @error('favicon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4 h-100">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0 fw-bold text-primary">
                                <i class="bi bi-card-text me-2"></i>Teks Tambahan
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Teks Footer</label>
                                <textarea name="footer_text" class="form-control @error('footer_text') is-invalid @enderror" rows="5">{{ old('footer_text', $pengaturan->footer_text) }}</textarea>
                                <small class="text-muted">Mendukung tag HTML standar</small>
                                @error('footer_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="alert alert-info border-0 shadow-sm mt-4">
                                <div class="d-flex gap-3">
                                    <i class="bi bi-info-circle-fill fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Informasi Global</h6>
                                        <p class="mb-0 small">Pengaturan ini akan diterapkan secara global di seluruh bagian sistem, termasuk pada header, footer, dan meta tag halaman.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-primary">
                        <i class="bi bi-palette-fill me-2"></i>Tema & Warna Aplikasi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4 text-center">
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold d-block">Warna Primer</label>
                            <input type="color" name="warna_primer" class="form-control form-control-color w-100 mb-2" 
                                value="{{ old('warna_primer', $pengaturan->warna_primer) }}" style="height: 60px; border-radius: 12px;">
                            <small class="text-muted">{{ $pengaturan->warna_primer }}</small>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold d-block">Warna Sekunder</label>
                            <input type="color" name="warna_sekunder" class="form-control form-control-color w-100 mb-2" 
                                value="{{ old('warna_sekunder', $pengaturan->warna_sekunder) }}" style="height: 60px; border-radius: 12px;">
                            <small class="text-muted">{{ $pengaturan->warna_sekunder }}</small>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold d-block">Warna Aksen</label>
                            <input type="color" name="warna_aksen" class="form-control form-control-color w-100 mb-2" 
                                value="{{ old('warna_aksen', $pengaturan->warna_aksen) }}" style="height: 60px; border-radius: 12px;">
                            <small class="text-muted">{{ $pengaturan->warna_aksen }}</small>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold d-block">Sidebar Sidebar</label>
                            <input type="color" name="warna_sidebar" class="form-control form-control-color w-100 mb-2" 
                                value="{{ old('warna_sidebar', $pengaturan->warna_sidebar) }}" style="height: 60px; border-radius: 12px;">
                            <small class="text-muted">{{ $pengaturan->warna_sidebar }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold text-primary">
                        <i class="bi bi-envelope-fill me-2"></i>Konfigurasi SMTP Email
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Atur konfigurasi server SMTP di bawah ini untuk mengirimkan pemberitahuan sistem lewat email secara otomatis kepada pengguna.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mail Host</label>
                                <input type="text" name="mail_host" class="form-control @error('mail_host') is-invalid @enderror" 
                                    value="{{ old('mail_host', $pengaturan->mail_host) }}" placeholder="e.g. smtp.gmail.com">
                                @error('mail_host')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mail Port</label>
                                <input type="number" name="mail_port" class="form-control @error('mail_port') is-invalid @enderror" 
                                    value="{{ old('mail_port', $pengaturan->mail_port) }}" placeholder="e.g. 587 atau 465">
                                @error('mail_port')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mail Encryption</label>
                                <select name="mail_encryption" class="form-select @error('mail_encryption') is-invalid @enderror">
                                    <option value="" {{ old('mail_encryption', $pengaturan->mail_encryption) == '' ? 'selected' : '' }}>None</option>
                                    <option value="tls" {{ old('mail_encryption', $pengaturan->mail_encryption) == 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ old('mail_encryption', $pengaturan->mail_encryption) == 'ssl' ? 'selected' : '' }}>SSL</option>
                                </select>
                                @error('mail_encryption')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mail Username</label>
                                <input type="text" name="mail_username" class="form-control @error('mail_username') is-invalid @enderror" 
                                    value="{{ old('mail_username', $pengaturan->mail_username) }}" placeholder="e.g. email@gmail.com">
                                @error('mail_username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mail Password</label>
                                <input type="password" name="mail_password" class="form-control @error('mail_password') is-invalid @enderror" 
                                    value="{{ old('mail_password', $pengaturan->mail_password) }}" placeholder="Masukkan password SMTP">
                                @error('mail_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Pengirim Email (Address)</label>
                                    <input type="email" name="mail_from_address" class="form-control @error('mail_from_address') is-invalid @enderror" 
                                        value="{{ old('mail_from_address', $pengaturan->mail_from_address) }}" placeholder="e.g. noreply@horizon.ac.id">
                                    @error('mail_from_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Nama Pengirim (Name)</label>
                                    <input type="text" name="mail_from_name" class="form-control @error('mail_from_name') is-invalid @enderror" 
                                        value="{{ old('mail_from_name', $pengaturan->mail_from_name) }}" placeholder="e.g. LPPM Horizon">
                                    @error('mail_from_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-5">
                <div class="card-body py-3 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-light px-4">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                    </button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.1);
    }
    .img-thumbnail {
        border-radius: 8px;
        padding: 5px;
    }
</style>
@endpush
