@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item active">Pengguna</li>
@endsection

@section('header-action')
    <a href="{{ route('master.pengguna.create') }}" class="btn btn-primary d-flex align-items-center gap-2" style="border-radius:10px;">
        <i class="bi bi-person-plus-fill"></i> Tambah Pengguna
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Daftar Akun Pengguna</h5>
        <form action="{{ route('master.pengguna.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            @if(request('search') || request('role'))
                <a href="{{ route('master.pengguna.index') }}" class="btn btn-light text-danger d-flex align-items-center gap-1" style="border-radius: 8px; border: 1px solid #fecaca; font-size: 0.85rem; font-weight: 500; height: 38px; padding: 0 12px;">
                    <i class="bi bi-x-circle-fill"></i> Bersihkan
                </a>
            @endif
            <select name="role" class="form-select filter-select" style="width:150px;" onchange="this.form.submit()">
                <option value="">Semua Role</option>
                @foreach(['ADMIN','OPERATOR','DOSEN','MAHASISWA','KEUANGAN','PIMPINAN'] as $role)
                    <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                @endforeach
            </select>
            <div class="position-relative" style="width:260px;">
                <i class="bi bi-search text-muted" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.85rem; pointer-events: none;"></i>
                <input type="text" name="search" class="form-control filter-search-input" placeholder="Cari nama atau username..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;">
                    <tr>
                        <th class="ps-4 py-3 border-0">Profil Pengguna</th>
                        <th class="py-3 border-0">Username / Akses</th>
                        <th class="py-3 border-0">Terhubung Dengan</th>
                        <th class="py-3 border-0">Status / Login Terakhir</th>
                        <th class="pe-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($penggunas as $usr)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#1e40af);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">
                                        {{ strtoupper(substr($usr->nama_lengkap, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="color:#1e293b;">{{ $usr->nama_lengkap }}</div>
                                        <div class="text-muted" style="font-size:.75rem;">{{ $usr->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-primary mb-1">
                                    <i class="bi bi-person-fill me-1"></i>{{ $usr->username }}
                                </div>
                                @php
                                    $roleColor = match($usr->role) {
                                        'ADMIN' => 'danger', 'OPERATOR' => 'warning', 'DOSEN' => 'primary',
                                        'REVIEWER' => 'info', 'PIMPINAN' => 'success', default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $roleColor }}" style="font-size:.7rem;">{{ $usr->role }}</span>
                            </td>
                            <td>
                                @if($usr->dosen)
                                    <span class="badge text-dark" style="background:#f1f5f9;border:1px solid #cbd5e1;"><i class="bi bi-person-badge me-1 text-primary"></i> Dosen: {{ $usr->dosen->nidn }}</span>
                                @elseif($usr->mahasiswa)
                                    <span class="badge text-dark" style="background:#f1f5f9;border:1px solid #cbd5e1;"><i class="bi bi-mortarboard me-1 text-info"></i> Mhs: {{ $usr->mahasiswa->nim }}</span>
                                @elseif($usr->unitKerja)
                                    <span class="badge text-dark" style="background:#f1f5f9;border:1px solid #cbd5e1;"><i class="bi bi-building me-1 text-success"></i> Unit: {{ $usr->unitKerja->kode_unit }}</span>
                                @else
                                    <span class="text-muted" style="font-size:.8rem;">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="mb-1">
                                    @if($usr->is_aktif)
                                        <span class="badge bg-success rounded-pill" style="font-size:.7rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill" style="font-size:.7rem;"><i class="bi bi-dash-circle me-1"></i>Nonaktif</span>
                                    @endif
                                </div>
                                <div class="text-muted" style="font-size:.75rem;">
                                    <i class="bi bi-clock-history me-1"></i>{{ $usr->last_login ? $usr->last_login->diffForHumans() : 'Belum pernah login' }}
                                </div>
                            </td>
                            <td class="pe-4 text-end">
                                <!-- Tombol Reset Password -->
                                <form action="{{ route('master.pengguna.reset', $usr->id_pengguna) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Reset password untuk akun ini menjadi \'FICT2024\'?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-light text-warning" title="Reset Password">
                                        <i class="bi bi-key-fill"></i>
                                    </button>
                                </form>

                                <a href="{{ route('master.pengguna.edit', $usr->id_pengguna) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                
                                <!-- Jangan tampilkan tombol hapus jika user = auth user -->
                                @if(auth()->id() != $usr->id_pengguna)
                                <form action="{{ route('master.pengguna.destroy', $usr->id_pengguna) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light" title="Hapus">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2 text-black-50"></i>
                                Tidak ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($penggunas->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $penggunas->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
