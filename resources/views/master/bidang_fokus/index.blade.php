@extends('layouts.admin')

@section('title', 'Master Bidang Fokus')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item active">Bidang Fokus</li>
@endsection

@section('header-action')
    <a href="{{ route('master.bidang-fokus.create') }}" class="btn btn-primary d-flex align-items-center gap-2" style="border-radius:10px;">
        <i class="bi bi-plus-lg"></i> Tambah Bidang Fokus
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Daftar Bidang Fokus</h5>
        <form action="{{ route('master.bidang-fokus.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(request('search'))
                <a href="{{ route('master.bidang-fokus.index') }}" class="btn btn-light text-danger d-flex align-items-center gap-1" style="border-radius: 8px; border: 1px solid #fecaca; font-size: 0.85rem; font-weight: 500; height: 38px; padding: 0 12px;">
                    <i class="bi bi-x-circle-fill"></i> Bersihkan
                </a>
            @endif
            <div class="position-relative" style="width:260px;">
                <i class="bi bi-search text-muted" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.85rem; pointer-events: none;"></i>
                <input type="text" name="search" class="form-control filter-search-input" placeholder="Cari nama atau kode..." value="{{ request('search') }}">
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;">
                    <tr>
                        <th class="ps-4 py-3 border-0">Kode</th>
                        <th class="py-3 border-0">Nama Bidang</th>
                        <th class="py-3 border-0">Deskripsi</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="pe-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($bidangFokusList as $bf)
                        <tr>
                            <td class="ps-4 fw-bold" style="color:#1e293b;">{{ $bf->kode_bidang }}</td>
                            <td class="fw-medium">{{ $bf->nama_bidang }}</td>
                            <td class="text-muted" style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $bf->deskripsi ?? '-' }}
                            </td>
                            <td>
                                @if($bf->is_aktif)
                                    <span class="badge bg-success rounded-pill" style="font-size:.7rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill" style="font-size:.7rem;"><i class="bi bi-dash-circle me-1"></i>Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('master.bidang-fokus.edit', $bf->id_bidang) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('master.bidang-fokus.destroy', $bf->id_bidang) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus bidang fokus ini?');">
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
                                Belum ada data bidang fokus.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($bidangFokusList->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $bidangFokusList->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
