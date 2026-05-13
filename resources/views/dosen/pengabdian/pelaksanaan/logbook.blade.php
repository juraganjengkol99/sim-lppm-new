@extends('layouts.admin')

@section('title', 'Logbook / Catatan Harian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dosen.pengabdian.pelaksanaan.index') }}">Pelaksanaan PkM</a></li>
    <li class="breadcrumb-item active">Logbook</li>
@endsection

@section('content')
<div class="row">
    <!-- Informasi Proposal -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius:12px; background: linear-gradient(135deg, #f8fafc, #f1f5f9);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-primary mb-1">{{ $proposal->judul }}</h5>
                        <p class="text-muted mb-0" style="font-size:.9rem;">
                            <i class="bi bi-tag me-1"></i> Skema: {{ $proposal->skema->nama_skema ?? '-' }} | 
                            <i class="bi bi-calendar me-1"></i> Tahun: {{ $proposal->tahun_pelaksanaan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Tambah Logbook -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-success"></i>Tambah Catatan Harian</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('dosen.pengabdian.pelaksanaan.logbook.store', $proposal->id_proposal) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tanggal Kegiatan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kegiatan" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Persentase Kemajuan (%) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="persentase_kemajuan" class="form-control" min="0" max="100" step="0.01" placeholder="Contoh: 15.5" required>
                            <span class="input-group-text">%</span>
                        </div>
                        <small class="text-muted">Estimasi capaian fisik/penelitian hingga hari ini.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Uraian Kegiatan <span class="text-danger">*</span></label>
                        <textarea name="uraian_kegiatan" class="form-control" rows="4" placeholder="Jelaskan secara singkat kegiatan yang dilakukan..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">File Bukti (Opsional)</label>
                        <input type="file" name="file_bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        <small class="text-muted">Format: JPG, PNG, atau PDF. Maksimal 5MB.</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold" style="border-radius:8px;">
                        <i class="bi bi-save me-1"></i> Simpan Catatan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Riwayat Logbook -->
    <div class="col-md-7">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Catatan Harian</h6>
            </div>
            <div class="card-body p-0">
                @if($logbooks->count() > 0)
                    <div class="list-group list-group-flush" style="border-radius:0 0 12px 12px;">
                        @foreach($logbooks as $log)
                        <div class="list-group-item p-4">
                            <div class="d-flex w-100 justify-content-between mb-2">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-calendar-event text-secondary me-2"></i>{{ \Carbon\Carbon::parse($log->tanggal_kegiatan)->format('d F Y') }}</h6>
                                <span class="badge bg-info text-dark rounded-pill">{{ number_format($log->persentase_kemajuan, 2) }}%</span>
                            </div>
                            <p class="mb-2 text-secondary" style="font-size:.9rem; white-space: pre-wrap;">{{ $log->uraian_kegiatan }}</p>
                            
                            <div class="d-flex justify-content-between align-items-end mt-3">
                                <div>
                                    @if($log->berkas->count() > 0)
                                        @foreach($log->berkas as $berkas)
                                            <a href="{{ asset('storage/' . $berkas->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius:6px; font-size:.8rem;">
                                                <i class="bi bi-paperclip"></i> {{ strlen($berkas->nama_berkas) > 30 ? substr($berkas->nama_berkas, 0, 30).'...' : $berkas->nama_berkas }}
                                            </a>
                                        @endforeach
                                    @else
                                        <span class="text-muted" style="font-size:.8rem;"><i class="bi bi-dash-circle me-1"></i>Tidak ada lampiran</span>
                                    @endif
                                </div>
                                <form action="{{ route('dosen.pengabdian.pelaksanaan.logbook.destroy', [$proposal->id_proposal, $log->id_catatan]) }}" method="POST" onsubmit="return confirm('Hapus catatan ini? File bukti juga akan terhapus secara permanen.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger px-2 py-1"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        Belum ada catatan harian. Silakan isi form di sebelah kiri untuk memulai logbook pertama Anda.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
