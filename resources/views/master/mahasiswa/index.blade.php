@extends('layouts.admin')

@section('title', 'Master Mahasiswa')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item active">Mahasiswa</li>
@endsection

@section('header-action')
    <a href="{{ route('master.mahasiswa.create') }}" class="btn btn-primary d-flex align-items-center gap-2" style="border-radius:10px;">
        <i class="bi bi-person-plus-fill"></i> Tambah Mahasiswa
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Daftar Mahasiswa</h5>
        <form action="{{ route('master.mahasiswa.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(request('search'))
                <a href="{{ route('master.mahasiswa.index') }}" class="btn btn-light text-danger d-flex align-items-center gap-1" style="border-radius: 8px; border: 1px solid #fecaca; font-size: 0.85rem; font-weight: 500; height: 38px; padding: 0 12px;">
                    <i class="bi bi-x-circle-fill"></i> Bersihkan
                </a>
            @endif
            <div class="position-relative" style="width:260px;">
                <i class="bi bi-search text-muted" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.85rem; pointer-events: none;"></i>
                <input type="text" name="search" class="form-control filter-search-input" placeholder="Cari nama atau NIM..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;">
                    <tr>
                        <th class="ps-4 py-3 border-0">NIM</th>
                        <th class="py-3 border-0">Nama Lengkap</th>
                        <th class="py-3 border-0">L/P</th>
                        <th class="py-3 border-0">Program Studi</th>
                        <th class="py-3 border-0">Angkatan</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="pe-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($mahasiswas as $mhs)
                        <tr>
                            <td class="ps-4 fw-bold" style="color:#1e293b;">{{ $mhs->nim }}</td>
                            <td>
                                <div class="fw-bold" style="color:#334155;">{{ $mhs->nama_lengkap }}</div>
                                @if($mhs->email)
                                    <div class="text-muted" style="font-size:.75rem;">{{ $mhs->email }}</div>
                                @endif
                            </td>
                            <td>{{ $mhs->jenis_kelamin }}</td>
                            <td>
                                <span class="badge" style="background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;">
                                    {{ $mhs->unitKerja ? $mhs->unitKerja->nama_unit : '-' }}
                                </span>
                            </td>
                            <td>{{ $mhs->tahun_angkatan ?? '-' }}</td>
                            <td>
                                @if($mhs->is_aktif)
                                    <span class="badge bg-success rounded-pill" style="font-size:.7rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill" style="font-size:.7rem;"><i class="bi bi-dash-circle me-1"></i>Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('master.mahasiswa.edit', $mhs->id_mahasiswa) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('master.mahasiswa.destroy', $mhs->id_mahasiswa) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?');">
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
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-mortarboard fs-1 d-block mb-2 text-black-50"></i>
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($mahasiswas->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $mahasiswas->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
