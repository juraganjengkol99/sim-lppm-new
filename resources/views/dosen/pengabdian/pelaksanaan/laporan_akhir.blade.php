@extends('layouts.admin')

@section('title', 'Laporan Akhir Pengabdian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dosen.pengabdian.pelaksanaan.index') }}">Pelaksanaan PkM</a></li>
    <li class="breadcrumb-item active">Laporan Akhir</li>
@endsection

@section('content')
<div class="row">
    <!-- Informasi Proposal -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius:12px; background: linear-gradient(135deg, #f8fafc, #f1f5f9);">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold text-primary mb-1">{{ $proposal->judul }}</h5>
                    <p class="text-muted mb-0" style="font-size:.9rem;">
                        <i class="bi bi-tag me-1"></i> Skema: {{ $proposal->skema->nama_skema ?? '-' }} | 
                        <i class="bi bi-cash me-1"></i> Dana: Rp {{ number_format($proposal->rab->sum('total') ?? 0, 0, ',', '.') }}
                    </p>
                </div>
                @if($laporan && $laporan->status == 'SUBMITTED')
                    <span class="badge bg-success fs-6 px-3 py-2"><i class="bi bi-check-circle-fill me-2"></i> Laporan Disubmit</span>
                @else
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2"><i class="bi bi-pencil-fill me-2"></i> Mode Draft</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="mb-0 fw-bold"><i class="bi bi-flag-fill me-2 text-success"></i>Formulir Pelaporan Akhir</h5>
                <p class="text-muted mb-0 mt-1" style="font-size:.9rem;">Lengkapi seluruh informasi di bawah ini sebelum melakukan Submit Final.</p>
            </div>
            
            <form action="{{ route('dosen.pengabdian.pelaksanaan.laporan-akhir.store', $proposal->id_proposal) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body p-4">
                    
                    <!-- BAGIAN 1: DOKUMEN UTAMA -->
                    <h6 class="fw-bold text-primary mb-3">1. Dokumen Utama Laporan</h6>
                    <div class="row bg-light p-3 rounded mb-4 border">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Ringkasan Eksekutif <span class="text-danger">*</span></label>
                            <textarea name="ringkasan" class="form-control" rows="4" placeholder="Jelaskan secara ringkas hasil pengabdian dan pencapaian tujuan..." required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>{{ old('ringkasan', $laporan->ringkasan ?? '') }}</textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Kata Kunci (Keywords) <span class="text-danger">*</span></label>
                            <input type="text" name="keyword" class="form-control" placeholder="Contoh: Pemberdayaan, UMKM, Teknologi Tepat Guna" value="{{ old('keyword', $laporan->keyword ?? '') }}" required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                            <small class="text-muted">Pisahkan dengan koma.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">File Laporan Substansi Akhir (PDF) @if(!$laporan || !$laporan->file_substansi) <span class="text-danger">*</span> @endif</label>
                            @if(!$laporan || $laporan->status != 'SUBMITTED')
                                <input type="file" name="file_substansi" class="form-control" accept="application/pdf" {{ (!$laporan || !$laporan->file_substansi) ? 'required' : '' }}>
                            @endif
                            @if($laporan && $laporan->file_substansi)
                                <div class="mt-2"><a href="{{ asset('storage/' . $laporan->file_substansi) }}" target="_blank" class="text-decoration-none"><i class="bi bi-file-pdf text-danger"></i> Lihat File Tersimpan</a></div>
                            @endif
                            <small class="text-muted">Maksimal 10MB.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Persentase Serapan Dana (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="persentase_dana_terserap" class="form-control" min="0" max="100" step="0.01" value="{{ old('persentase_dana_terserap', $laporan->persentase_dana_terserap ?? 0) }}" required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">File Poster/Infografis <span class="text-danger">*</span></label>
                            @if(!$laporan || $laporan->status != 'SUBMITTED')
                                <input type="file" name="file_poster" class="form-control" accept="application/pdf,image/png,image/jpeg" {{ (!$laporan || !$laporan->file_poster) ? 'required' : '' }}>
                            @endif
                            @if($laporan && $laporan->file_poster)
                                <div class="mt-2"><a href="{{ asset('storage/' . $laporan->file_poster) }}" target="_blank" class="text-decoration-none"><i class="bi bi-image text-primary"></i> Lihat Poster Tersimpan</a></div>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">URL Video Profil (Opsional)</label>
                            <input type="url" name="url_video_profile" class="form-control" placeholder="Contoh: https://youtube.com/..." value="{{ old('url_video_profile', $laporan->url_video_profile ?? '') }}" {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                        </div>
                    </div>

                    <!-- BAGIAN 2: BUKTI PENGELUARAN (MVP 1 ITEM) -->
                    @php $kuitansi = $laporan ? $laporan->buktiPengeluaran->first() : null; @endphp
                    <h6 class="fw-bold text-primary mb-3">2. Rekapitulasi Bukti Pengeluaran Dana</h6>
                    <div class="row bg-light p-3 rounded mb-4 border">
                        <div class="col-md-12 mb-2">
                            <div class="alert alert-warning py-2 mb-3" style="font-size:.85rem;">
                                <i class="bi bi-info-circle-fill me-1"></i> (MVP) Unggah 1 file PDF yang menggabungkan seluruh kuitansi pengeluaran yang menjadi bukti serapan dana Anda.
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Deskripsi Kuitansi Gabungan <span class="text-danger">*</span></label>
                            <input type="text" name="deskripsi_kuitansi" class="form-control" placeholder="Contoh: Kuitansi Gabungan Bahan Habis Pakai dan Honor" value="{{ old('deskripsi_kuitansi', $kuitansi->deskripsi ?? '') }}" required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Total Pengeluaran (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_kuitansi" class="form-control" min="1" value="{{ old('jumlah_kuitansi', $kuitansi->jumlah ?? 0) }}" required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">File Kuitansi (PDF/JPG) @if(!$kuitansi || !$kuitansi->file_path) <span class="text-danger">*</span> @endif</label>
                            @if(!$laporan || $laporan->status != 'SUBMITTED')
                                <input type="file" name="file_kuitansi" class="form-control" accept="application/pdf,image/png,image/jpeg" {{ (!$kuitansi || !$kuitansi->file_path) ? 'required' : '' }}>
                            @endif
                            @if($kuitansi && $kuitansi->file_path)
                                <div class="mt-2"><a href="{{ asset('storage/' . $kuitansi->file_path) }}" target="_blank" class="text-decoration-none"><i class="bi bi-receipt text-success"></i> Lihat Kuitansi Tersimpan</a></div>
                            @endif
                        </div>
                    </div>

                    <!-- BAGIAN 3: LUARAN WAJIB (MVP 1 ITEM) -->
                    @php $luaran = $laporan ? $laporan->luaranWajib->first() : null; @endphp
                    <h6 class="fw-bold text-primary mb-3">3. Capaian Luaran Wajib (Publikasi)</h6>
                    <div class="row bg-light p-3 rounded mb-4 border">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Judul Artikel <span class="text-danger">*</span></label>
                            <input type="text" name="judul_artikel" class="form-control" placeholder="Judul artikel yang dipublikasikan/disubmit" value="{{ old('judul_artikel', $luaran->judul_artikel ?? '') }}" required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Jurnal/Prosiding <span class="text-danger">*</span></label>
                            <input type="text" name="nama_jurnal" class="form-control" value="{{ old('nama_jurnal', $luaran->nama_jurnal ?? '') }}" required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">E-ISSN <span class="text-danger">*</span></label>
                            <input type="text" name="eissn" class="form-control" placeholder="xxxx-xxxx" value="{{ old('eissn', $luaran->eissn ?? '') }}" required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Lembaga Pengindeks <span class="text-danger">*</span></label>
                            <input type="text" name="lembaga_indeks" class="form-control" placeholder="SINTA 1-6, Scopus, WOS, dll" value="{{ old('lembaga_indeks', $luaran->lembaga_indeks ?? '') }}" required {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Status Penulis <span class="text-danger">*</span></label>
                            @if($laporan && $laporan->status == 'SUBMITTED')
                                <input type="text" class="form-control" value="{{ $luaran->status_penulis ?? '' }}" readonly>
                                <input type="hidden" name="status_penulis" value="{{ $luaran->status_penulis ?? '' }}">
                            @else
                                <select name="status_penulis" class="form-select" required>
                                    <option value="First Author" {{ ($luaran && $luaran->status_penulis == 'First Author') ? 'selected' : '' }}>First Author</option>
                                    <option value="Co-Author" {{ ($luaran && $luaran->status_penulis == 'Co-Author') ? 'selected' : '' }}>Co-Author</option>
                                    <option value="Corresponding Author" {{ ($luaran && $luaran->status_penulis == 'Corresponding Author') ? 'selected' : '' }}>Corresponding Author</option>
                                </select>
                            @endif
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Status Artikel <span class="text-danger">*</span></label>
                            @if($laporan && $laporan->status == 'SUBMITTED')
                                <input type="text" class="form-control" value="{{ $luaran->status_artikel ?? '' }}" readonly>
                                <input type="hidden" name="status_artikel" value="{{ $luaran->status_artikel ?? '' }}">
                            @else
                                <select name="status_artikel" class="form-select" required>
                                    <option value="DRAFT" {{ ($luaran && $luaran->status_artikel == 'DRAFT') ? 'selected' : '' }}>Draft</option>
                                    <option value="SUBMITTED" {{ ($luaran && $luaran->status_artikel == 'SUBMITTED') ? 'selected' : '' }}>Submitted/Under Review</option>
                                    <option value="ACCEPTED" {{ ($luaran && $luaran->status_artikel == 'ACCEPTED') ? 'selected' : '' }}>Accepted</option>
                                    <option value="PUBLISHED" {{ ($luaran && $luaran->status_artikel == 'PUBLISHED') ? 'selected' : '' }}>Published</option>
                                </select>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">URL Jurnal / Tautan Artikel</label>
                            <input type="url" name="url_jurnal" class="form-control" placeholder="https://..." value="{{ old('url_jurnal', $luaran->url_jurnal ?? '') }}" {{ ($laporan && $laporan->status == 'SUBMITTED') ? 'readonly' : '' }}>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Bukti Publish (PDF) @if(!$luaran || !$luaran->file_dokumen) <span class="text-danger">*</span> @endif</label>
                            @if(!$laporan || $laporan->status != 'SUBMITTED')
                                <input type="file" name="file_artikel" class="form-control" accept="application/pdf" {{ (!$luaran || !$luaran->file_dokumen) ? 'required' : '' }}>
                            @endif
                            @if($luaran && $luaran->file_dokumen)
                                <div class="mt-2"><a href="{{ asset('storage/' . $luaran->file_dokumen) }}" target="_blank" class="text-decoration-none"><i class="bi bi-file-text text-info"></i> Lihat Bukti Publish</a></div>
                            @endif
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Naskah Artikel (PDF) @if(!$luaran || !$luaran->file_naskah) <span class="text-danger">*</span> @endif</label>
                            @if(!$laporan || $laporan->status != 'SUBMITTED')
                                <input type="file" name="file_naskah" class="form-control" accept="application/pdf" {{ (!$luaran || !$luaran->file_naskah) ? 'required' : '' }}>
                            @endif
                            @if($luaran && $luaran->file_naskah)
                                <div class="mt-2"><a href="{{ asset('storage/' . $luaran->file_naskah) }}" target="_blank" class="text-decoration-none"><i class="bi bi-file-earmark-text text-primary"></i> Lihat Naskah</a></div>
                            @endif
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Bukti Submit (PDF) @if(!$luaran || !$luaran->file_bukti_submit) <span class="text-danger">*</span> @endif</label>
                            @if(!$laporan || $laporan->status != 'SUBMITTED')
                                <input type="file" name="file_bukti_submit" class="form-control" accept="application/pdf" {{ (!$luaran || !$luaran->file_bukti_submit) ? 'required' : '' }}>
                            @endif
                            @if($luaran && $luaran->file_bukti_submit)
                                <div class="mt-2"><a href="{{ asset('storage/' . $luaran->file_bukti_submit) }}" target="_blank" class="text-decoration-none"><i class="bi bi-file-earmark-check text-success"></i> Lihat Bukti Submit</a></div>
                            @endif
                        </div>
                    </div>

                </div>

                @if(!$laporan || $laporan->status != 'SUBMITTED')
                <div class="card-footer bg-white border-top p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-outline-primary w-100 fw-bold" style="border-radius:8px;">
                                <i class="bi bi-save me-1"></i> Simpan Draft Laporan
                            </button>
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <button type="submit" name="submit_final" value="1" class="btn btn-success w-100 fw-bold" style="border-radius:8px;" onclick="return confirm('Apakah Anda yakin ingin melakukan submit final? Laporan tidak dapat diubah setelah disubmit.');">
                                <i class="bi bi-send-check me-1"></i> Submit Laporan Akhir Final
                            </button>
                        </div>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
