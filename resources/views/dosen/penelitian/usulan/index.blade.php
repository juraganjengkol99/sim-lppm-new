@extends('layouts.admin')

@section('title', 'Usulan Penelitian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Penelitian</li>
    <li class="breadcrumb-item active">Usulan Proposal</li>
@endsection

@section('header-action')
    <a href="{{ route('dosen.penelitian.usulan.create') }}" class="btn btn-primary d-flex align-items-center gap-2" style="border-radius:10px;">
        <i class="bi bi-file-earmark-plus"></i> Buat Usulan Baru
    </a>
@endsection

@section('content')
{{-- Filter Row --}}
<div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
    <div class="card-body p-3">
        <form action="{{ route('dosen.penelitian.usulan.index') }}" method="GET" class="row g-2">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul atau kode usulan..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="DRAFT" {{ request('status') == 'DRAFT' ? 'selected' : '' }}>DRAFT</option>
                    <option value="DIAJUKAN" {{ request('status') == 'DIAJUKAN' ? 'selected' : '' }}>DIAJUKAN</option>
                    <option value="DIREVIEW" {{ request('status') == 'DIREVIEW' ? 'selected' : '' }}>DIREVIEW</option>
                    <option value="DISETUJUI" {{ request('status') == 'DISETUJUI' ? 'selected' : '' }}>DISETUJUI</option>
                    <option value="DITOLAK" {{ request('status') == 'DITOLAK' ? 'selected' : '' }}>DITOLAK</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="id_tahun" class="form-select form-select-sm">
                    <option value="">-- Tahun --</option>
                    @foreach($tahuns as $th)
                        <option value="{{ $th->id_tahun }}" {{ request('id_tahun') == $th->id_tahun ? 'selected' : '' }}>{{ $th->tahun }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill fw-bold">Filter</button>
                <a href="{{ route('dosen.penelitian.usulan.index') }}" class="btn btn-sm btn-outline-secondary flex-fill">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Daftar Usulan Penelitian Anda</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8fafc;color:#475569;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em;">
                    <tr>
                        <th class="ps-4 py-3 border-0">Kode & Tahun</th>
                        <th class="py-3 border-0">Judul Usulan</th>
                        <th class="py-3 border-0">Skema</th>
                        <th class="py-3 border-0">Status</th>
                        <th class="pe-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.9rem;">
                    @forelse($proposals as $prop)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold" style="color:#1e293b;">{{ $prop->kode_proposal }}</div>
                                <div class="text-muted" style="font-size:.75rem;">Pelaksanaan: {{ $prop->tahun_pelaksanaan }}</div>
                            </td>
                            <td>
                                <div class="fw-bold" style="color:#334155;">{{ Str::limit($prop->judul, 60) }}</div>
                                <div class="text-muted" style="font-size:.75rem;">
                                    <i class="bi bi-person me-1"></i>
                                    @if($prop->id_ketua == Auth::user()->id_dosen)
                                        Sebagai Ketua
                                    @else
                                        Sebagai Anggota
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;">
                                    {{ $prop->skema ? $prop->skema->nama_skema : '-' }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $badge = 'secondary';
                                    if ($prop->status == 'DRAFT') $badge = 'warning text-dark';
                                    if ($prop->status == 'DIAJUKAN') $badge = 'info text-dark';
                                    if ($prop->status == 'DISETUJUI') $badge = 'success';
                                    if ($prop->status == 'DITOLAK') $badge = 'danger';
                                @endphp
                                <span class="badge bg-{{ $badge }} rounded-pill" style="font-size:.7rem;">{{ $prop->status }}</span>
                            </td>
                            <td class="pe-4 text-end">
                                @if($prop->status == 'DRAFT' || $prop->status == 'DIKEMBALIKAN')
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('dosen.penelitian.usulan.edit', $prop->id_proposal) }}" class="btn btn-sm btn-outline-primary" style="border-radius:6px;" title="Lanjutkan Pengisian">
                                            <i class="bi bi-pencil-square me-1"></i> Edit Usulan
                                        </a>
                                        @if($prop->id_ketua == Auth::user()->id_dosen)
                                            <form action="{{ route('dosen.penelitian.usulan.destroy', $prop->id_proposal) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proposal ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:6px;" title="Hapus DRAFT">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <a href="{{ route('dosen.penelitian.usulan.show', $prop->id_proposal) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:6px;" title="Lihat Detail">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-file-earmark-x fs-1 d-block mb-2 text-black-50"></i>
                                Anda belum memiliki usulan penelitian. <br>
                                <a href="{{ route('dosen.penelitian.usulan.create') }}" class="btn btn-sm btn-primary mt-3"><i class="bi bi-plus"></i> Buat Usulan Sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($proposals->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-end">
        {{ $proposals->links() }}
    </div>
    @endif
</div>
@endsection
