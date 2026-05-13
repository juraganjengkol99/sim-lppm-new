@extends('layouts.admin')

@section('title', 'Master Tahun Anggaran')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item active">Tahun Anggaran</li>
@endsection

@section('header-action')
    <a href="{{ route('master.tahun-anggaran.create') }}" class="btn btn-primary d-flex align-items-center gap-2" style="border-radius:10px;">
        <i class="bi bi-plus-lg"></i> Tambah Tahun Anggaran
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px; max-width: 800px;">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Daftar Tahun Anggaran</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;">
                    <tr>
                        <th class="ps-4 py-3 border-0" width="15%">Tahun</th>
                        <th class="py-3 border-0">Keterangan</th>
                        <th class="py-3 border-0" width="15%">Status</th>
                        <th class="pe-4 py-3 border-0 text-end" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($tahuns as $ta)
                        <tr>
                            <td class="ps-4 fw-bold" style="color:#1e293b;">{{ $ta->tahun }}</td>
                            <td class="text-muted">{{ $ta->keterangan ?? '-' }}</td>
                            <td>
                                @if($ta->is_aktif)
                                    <span class="badge bg-success rounded-pill" style="font-size:.7rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill" style="font-size:.7rem;"><i class="bi bi-dash-circle me-1"></i>Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('master.tahun-anggaran.edit', $ta->id_tahun) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('master.tahun-anggaran.destroy', $ta->id_tahun) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-black-50"></i>
                                Belum ada data tahun anggaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tahuns->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $tahuns->links() }}
    </div>
    @endif
</div>
@endsection
