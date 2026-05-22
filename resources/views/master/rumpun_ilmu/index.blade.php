@extends('layouts.admin')

@section('title', 'Master Rumpun Ilmu')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item active">Rumpun Ilmu</li>
@endsection

@section('header-action')
    <a href="{{ route('master.rumpun-ilmu.create') }}" class="btn btn-primary d-flex align-items-center gap-2" style="border-radius:10px;">
        <i class="bi bi-plus-lg"></i> Tambah Rumpun Ilmu
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Daftar Rumpun Ilmu</h5>
        <form action="{{ route('master.rumpun-ilmu.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(request('search'))
                <a href="{{ route('master.rumpun-ilmu.index') }}" class="btn btn-light text-danger d-flex align-items-center gap-1" style="border-radius: 8px; border: 1px solid #fecaca; font-size: 0.85rem; font-weight: 500; height: 38px; padding: 0 12px;">
                    <i class="bi bi-x-circle-fill"></i> Bersihkan
                </a>
            @endif
            <div class="position-relative" style="width:260px;">
                <i class="bi bi-search text-muted" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.85rem; pointer-events: none;"></i>
                <input type="text" name="search" class="form-control filter-search-input" placeholder="Cari nama, kode atau induk..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;">
                    <tr>
                        <th class="ps-4 py-3 border-0">Kode</th>
                        <th class="py-3 border-0">Nama Rumpun Ilmu</th>
                        <th class="py-3 border-0">Tipe</th>
                        <th class="py-3 border-0">Rumpun Induk</th>
                        <th class="pe-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($rumpunIlmus as $ri)
                        <tr>
                            <td class="ps-4 fw-bold" style="color:#1e293b;">{{ $ri->kode_rumpun }}</td>
                            <td class="fw-medium">
                                @if($ri->id_rumpun_induk)
                                    <span class="text-muted me-1">--</span> {{ $ri->nama_rumpun }}
                                @else
                                    {{ $ri->nama_rumpun }}
                                @endif
                            </td>
                            <td>
                                @if($ri->id_rumpun_induk)
                                    <span class="badge bg-light text-secondary border rounded-pill" style="font-size:.7rem; font-weight:600;">
                                        Sub Rumpun
                                    </span>
                                @else
                                    <span class="badge bg-primary-light text-white rounded-pill" style="font-size:.7rem; font-weight:600; background-color: var(--primary) !important;">
                                        Rumpun Induk
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted">
                                {{ $ri->indukRumpun ? $ri->indukRumpun->nama_rumpun : '-' }}
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('master.rumpun-ilmu.edit', $ri->id_rumpun) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('master.rumpun-ilmu.destroy', $ri->id_rumpun) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus rumpun ilmu ini?');">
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
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-black-50"></i>
                                Belum ada data rumpun ilmu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($rumpunIlmus->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $rumpunIlmus->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
