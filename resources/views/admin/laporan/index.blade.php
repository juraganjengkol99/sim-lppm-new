@extends('layouts.admin')
@section('title', 'Verifikasi Laporan Akhir')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Verifikasi Laporan Akhir</li>
@endsection

@section('content')
{{-- Filter Card --}}
<div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
    <div class="card-body p-3">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-2">
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul proposal, kode, atau ketua..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="SUBMITTED" {{ request('status') == 'SUBMITTED' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="VERIFIED" {{ request('status') == 'VERIFIED' ? 'selected' : '' }}>Terverifikasi</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill fw-bold">Filter</button>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-secondary flex-fill">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-flag-fill me-2 text-success"></i>Laporan Akhir Masuk</h5>
        <span class="badge bg-info text-dark fs-6 px-3">Total: {{ $laporan->total() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Proposal</th>
                        <th>Ketua</th>
                        <th>Serapan Dana</th>
                        <th>Luaran</th>
                        <th>Tgl Submit</th>
                        <th>Status Laporan</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $lap)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold" style="font-size:.85rem;max-width:280px;">{{ Str::limit($lap->proposal->judul ?? '-', 55) }}</div>
                            <small class="text-muted">{{ $lap->proposal->skema->nama_skema ?? '-' }} · {{ $lap->proposal->tahun_pelaksanaan ?? '' }}</small>
                        </td>
                        <td style="font-size:.85rem;">{{ $lap->proposal->ketua->nama_lengkap ?? '-' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $lap->persentase_dana_terserap ?? 0 }}%</span></td>
                        <td>
                            @php $luaranCount = $lap->luaranWajib->count(); @endphp
                            <span class="badge {{ $luaranCount > 0 ? 'bg-success' : 'bg-secondary' }}">{{ $luaranCount }} Luaran</span>
                        </td>
                        <td style="font-size:.8rem;">{{ $lap->tanggal_submit ? \Carbon\Carbon::parse($lap->tanggal_submit)->format('d M Y') : '-' }}</td>
                        <td>
                            @if($lap->status === 'SUBMITTED')
                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                            @elseif($lap->status === 'VERIFIED')
                                <span class="badge bg-success">Terverifikasi ✓</span>
                            @else
                                <span class="badge bg-secondary">{{ $lap->status }}</span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                @if($lap->file_substansi)
                                    <a href="{{ asset('storage/'.$lap->file_substansi) }}" target="_blank" class="btn btn-sm btn-outline-primary" style="border-radius:6px;"><i class="bi bi-file-pdf"></i> Lihat</a>
                                @endif
                                @if($lap->status === 'SUBMITTED')
                                    <form action="{{ route('admin.laporan.verifikasi', $lap->id_lapakhir) }}" method="POST" onsubmit="return confirm('Verifikasi laporan ini? Status proposal akan berubah menjadi SELESAI.');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" style="border-radius:6px;"><i class="bi bi-check-lg"></i> Verifikasi</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center p-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada laporan akhir yang disubmit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($laporan->hasPages())
    <div class="card-footer bg-white p-3">{{ $laporan->links() }}</div>
    @endif
</div>
@endsection
