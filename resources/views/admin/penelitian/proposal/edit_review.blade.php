@extends('layouts.admin')

@section('title', 'Admin: Edit Penilaian Reviewer')

@push('styles')
<style>
    .score-input {
        width: 80px;
        text-align: center;
        font-weight: bold;
        font-size: 1.1rem;
    }
    .intervention-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
        border-radius: 12px;
    }
</style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.penelitian.proposal.index') }}">Proposal Masuk</a></li>
    <li class="breadcrumb-item active">Edit Penilaian</li>
@endsection

@section('content')
<div class="intervention-header p-4 mb-4 shadow-sm d-flex align-items-center justify-content-between">
    <div>
        <h4 class="mb-1 fw-bold"><i class="bi bi-shield-lock me-2 text-warning"></i>Mode Intervensi Admin</h4>
        <p class="mb-0 opacity-75 small">Anda sedang mengedit hasil penilaian dari Reviewer: <strong>{{ $penugasan->reviewer->nama_lengkap }}</strong></p>
    </div>
    <a href="{{ route('admin.penelitian.proposal.index') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</div>

<div class="row">
    <!-- Informasi Proposal -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 20px; border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3 text-center">
                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-info-square me-2"></i>Ringkasan Usulan</h6>
            </div>
            <div class="card-body p-4" style="font-size:0.9rem;">
                <p class="text-muted mb-1 small uppercase fw-bold">Judul Proposal:</p>
                <h6 class="fw-bold lh-base">{{ $penugasan->proposal->judul }}</h6>
                <hr>
                
                <p class="text-muted mb-1 small uppercase fw-bold">Ketua Pengusul:</p>
                <div class="fw-bold">{{ $penugasan->proposal->ketua->nama_lengkap ?? '-' }}</div>
                <div class="text-muted mb-3 small">NIDN: {{ $penugasan->proposal->ketua->nidn ?? '-' }}</div>

                <p class="text-muted mb-1 small uppercase fw-bold">Skema:</p>
                <div class="fw-bold mb-3">{{ $penugasan->proposal->skema->nama_skema ?? '-' }}</div>

                @php
                    $doc = $penugasan->proposal->dokumen->where('jenis_dokumen', 'PROPOSAL_LENGKAP')->first();
                @endphp
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary fw-bold" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#modalDetailProposal">
                        <i class="bi bi-eye me-2"></i> Cek Detail Usulan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Borang Penilaian -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-primary"></i>Form Perbaikan Penilaian</h6>
            </div>
            <div class="card-body p-4">
                
                <form action="{{ route('admin.penelitian.proposal.review.update', $penugasan->id_penugasan) }}" method="POST" id="formPenilaian">
                    @csrf
                    
                    @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius:10px;">
                        <ul class="mb-0 fw-bold small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center small uppercase fw-bold">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Kriteria Penilaian</th>
                                    <th width="120">Skor (0-10)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $criterias = [
                                        ['name' => 'kebaruan_kontribusi_ilmiah', 'label' => 'Kebaruan & Kontribusi Ilmiah', 'desc' => 'Tingkat orisinalitas dan signifikansi kontribusi penelitian.'],
                                        ['name' => 'kesesuaian_roadmap_prodi', 'label' => 'Kesesuaian Roadmap', 'desc' => 'Kesesuaian dengan Rencana Induk Penelitian (RIP).'],
                                        ['name' => 'rumusan_masalah_tujuan', 'label' => 'Rumusan Masalah & Tujuan', 'desc' => 'Kejelasan rumusan masalah dan kesesuaian dengan tujuan.'],
                                        ['name' => 'tinjauan_pustaka_state_of_art', 'label' => 'Tinjauan Pustaka & State of Art', 'desc' => 'Kedalaman referensi mutakhir dan penyajian gap penelitian.'],
                                        ['name' => 'metode_penelitian', 'label' => 'Metode Penelitian', 'desc' => 'Ketepatan metode, tahapan, dan instrumen.'],
                                        ['name' => 'kelayakan', 'label' => 'Kelayakan Pelaksanaan', 'desc' => 'Kualifikasi tim pengusul dan kewajaran jadwal.'],
                                        ['name' => 'luaran_penelitian', 'label' => 'Target Luaran Penelitian', 'desc' => 'Kesesuaian target publikasi/produk.'],
                                        ['name' => 'rab', 'label' => 'Kewajaran RAB', 'desc' => 'Kesesuaian dan rasionalitas anggaran.'],
                                        ['name' => 'dampak_penelitian', 'label' => 'Dampak Penelitian', 'desc' => 'Manfaat bagi institusi, masyarakat, atau industri.']
                                    ];
                                @endphp
                                @foreach($criterias as $idx => $c)
                                <tr>
                                    <td class="text-center fw-bold">{{ $idx + 1 }}</td>
                                    <td><strong>{{ $c['label'] }}</strong><br><small class="text-muted">{{ $c['desc'] }}</small></td>
                                    <td><input type="number" name="{{ $c['name'] }}" class="form-control score-input" min="0" max="10" required value="{{ old($c['name'], $penilaian->{$c['name']} ?? 0) }}"></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end fw-bold fs-6">TOTAL SKOR:</td>
                                    <td class="text-center fs-5 fw-bold text-primary" id="totalSkorDisplay">0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small uppercase text-muted">Catatan / Komentar Reviewer <span class="text-danger">*</span></label>
                        <textarea name="note_reviewer" class="form-control" rows="5" placeholder="Berikan komentar atau saran perbaikan..." required>{{ old('note_reviewer', $penilaian->note_reviewer ?? '') }}</textarea>
                    </div>

                    <div class="mb-4 p-3 {{ $errors->has('rekomendasi') ? 'bg-light border-danger' : 'bg-light border' }}" style="border-radius:10px; {{ $errors->has('rekomendasi') ? 'border-width: 2px;' : '' }}">
                        <label class="form-label fw-bold d-block mb-3 small uppercase text-muted">Rekomendasi Akhir <span class="text-danger">*</span></label>
                        
                        <div class="d-flex flex-wrap gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="rekomendasi" id="rek_setuju" value="DISETUJUI" {{ (old('rekomendasi', $penilaian->rekomendasi ?? '') == 'DISETUJUI') ? 'checked' : '' }} required>
                                <label class="form-check-label fw-bold text-success" for="rek_setuju">
                                    <i class="bi bi-check-circle-fill me-1"></i> DISETUJUI
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="rekomendasi" id="rek_revisi" value="REVISI" {{ (old('rekomendasi', $penilaian->rekomendasi ?? '') == 'REVISI') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-warning text-dark" for="rek_revisi">
                                    <i class="bi bi-arrow-repeat me-1"></i> REVISI
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="rekomendasi" id="rek_tolak" value="DITOLAK" {{ (old('rekomendasi', $penilaian->rekomendasi ?? '') == 'DITOLAK') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-danger" for="rek_tolak">
                                    <i class="bi bi-x-circle-fill me-1"></i> DITOLAK
                                </label>
                            </div>
                        </div>
                        @error('rekomendasi')
                            <div class="text-danger small mt-2 fw-bold"><i class="bi bi-exclamation-circle-fill me-1"></i> Rekomendasi wajib dipilih!</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark btn-lg fw-bold shadow-sm" onclick="return confirm('Anda akan mengubah hasil penilaian reviewer sebagai Admin. Lanjutkan?')">
                            <i class="bi bi-save me-2"></i> Update Penilaian Sebagai Admin
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

{{-- Modal Detail Proposal (Reuse minimal content) --}}
<div class="modal fade" id="modalDetailProposal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Detail Usulan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Silakan buka file proposal lengkap untuk melihat detail substansi.</p>
                @if($doc)
                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-danger w-100 fw-bold">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Buka File Proposal
                    </a>
                @else
                    <div class="alert alert-warning text-center">File proposal tidak tersedia.</div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const inputs = document.querySelectorAll('.score-input');
        const totalDisplay = document.getElementById('totalSkorDisplay');

        function calculateTotal() {
            let total = 0;
            inputs.forEach(input => {
                let val = parseInt(input.value);
                if(!isNaN(val)) total += val;
            });
            totalDisplay.textContent = total;
        }

        inputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
            input.addEventListener('change', function() {
                if(this.value < 0) this.value = 0;
                if(this.value > 10) this.value = 10;
                calculateTotal();
            });
        });
        
        calculateTotal();
    });
</script>
@endpush
