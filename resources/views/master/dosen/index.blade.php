@extends('layouts.admin')

@section('title', 'Master Dosen')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item active">Dosen</li>
@endsection

@section('header-action')
    <a href="{{ route('master.dosen.create') }}" class="btn btn-primary d-flex align-items-center gap-2" style="border-radius:10px;">
        <i class="bi bi-person-plus-fill"></i> Tambah Dosen
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Daftar Dosen</h5>
        <form action="{{ route('master.dosen.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(request('search'))
                <a href="{{ route('master.dosen.index') }}" class="btn btn-light text-danger d-flex align-items-center gap-1" style="border-radius: 8px; border: 1px solid #fecaca; font-size: 0.85rem; font-weight: 500; height: 38px; padding: 0 12px;">
                    <i class="bi bi-x-circle-fill"></i> Bersihkan
                </a>
            @endif
            <div class="position-relative" style="width:260px;">
                <i class="bi bi-search text-muted" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.85rem; pointer-events: none;"></i>
                <input type="text" name="search" class="form-control filter-search-input" placeholder="Cari nama, NIDN, atau NIP..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;">
                    <tr>
                        <th class="ps-4 py-3 border-0">NIDN / NIP</th>
                        <th class="py-3 border-0">Nama Lengkap</th>
                        <th class="py-3 border-0">Unit Kerja</th>
                        <th class="py-3 border-0">Jabatan</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="pe-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($dosens as $dosen)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold" style="color:#1e293b;">{{ $dosen->nidn }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $dosen->nip ?? '-' }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:36px;height:36px;border-radius:50%;background:rgba(59,130,246,.1);display:flex;align-items:center;justify-content:center;color:#3b82f6;font-weight:700;">
                                        {{ strtoupper(substr($dosen->nama_lengkap, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="color:#334155;">{{ $dosen->nama_gelar }}</div>
                                        <div class="text-muted" style="font-size:.75rem;">{{ $dosen->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;">
                                    {{ $dosen->unitKerja ? $dosen->unitKerja->nama_unit : '-' }}
                                </span>
                            </td>
                            <td>
                                <div style="color:#334155;font-weight:500;">{{ $dosen->jabatan_fungsional ?? '-' }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $dosen->pangkat_golongan ?? '-' }}</div>
                            </td>
                            <td>
                                @if($dosen->is_aktif)
                                    <span class="badge bg-success rounded-pill" style="font-size:.7rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill" style="font-size:.7rem;"><i class="bi bi-dash-circle me-1"></i>Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('master.dosen.edit', $dosen->id_dosen) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('master.dosen.destroy', $dosen->id_dosen) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus data dosen ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light" title="Hapus">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2 text-black-50"></i>
                                Belum ada data dosen.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($dosens->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $dosens->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
