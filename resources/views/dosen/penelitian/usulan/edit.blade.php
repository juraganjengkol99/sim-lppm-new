@extends('layouts.admin')

@section('title', 'Lengkapi Usulan Penelitian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dosen.penelitian.usulan.index') }}">Usulan Proposal</a></li>
    <li class="breadcrumb-item active">Edit Borang</li>
@endsection

@push('styles')
<style>
    .substansi-block .ck-editor__editable {
        min-height: 200px;
        font-family: 'Inter', sans-serif;
        font-size: .9rem;
        line-height: 1.75;
        color: #1e293b;
    }
    .substansi-block .ck-toolbar {
        border-radius: 8px 8px 0 0 !important;
        background: #f8fafc !important;
    }
    .substansi-block .ck-editor__editable {
        border-radius: 0 0 8px 8px !important;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-4 pb-0">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold mb-1" style="color:#1e293b;">{{ $proposal->judul }}</h4>
                        <span class="badge bg-warning text-dark"><i class="bi bi-journal-text me-1"></i> STATUS: {{ $proposal->status }}</span>
                        <span class="text-muted ms-2" style="font-size:.85rem;">Kode: {{ $proposal->kode_proposal }}</span>
                    </div>
                    <div>
                        <button type="button" class="btn btn-success" style="border-radius:8px;"
                            onclick="document.getElementById('berkas-tab').click(); setTimeout(function(){ document.getElementById('btn-submit-proposal').scrollIntoView({behavior:'smooth', block:'center'}); }, 350);">
                            <i class="bi bi-send-fill me-1"></i> Ajukan Proposal
                        </button>
                    </div>
                </div>

                <!-- WIZARD TABS -->
                <ul class="nav nav-tabs border-0" id="proposalTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold px-4 py-3" id="identitas-tab" data-bs-toggle="tab" data-bs-target="#identitas" type="button" role="tab" style="color:#3b82f6;border-top-left-radius:12px;border-top-right-radius:12px;">
                            <i class="bi bi-card-text me-1"></i> 1. Identitas Usulan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="anggota-tab" data-bs-toggle="tab" data-bs-target="#anggota" type="button" role="tab">
                            <i class="bi bi-people me-1"></i> 2. Anggota Peneliti
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="substansi-tab" data-bs-toggle="tab" data-bs-target="#substansi" type="button" role="tab">
                            <i class="bi bi-file-earmark-richtext me-1"></i> 3. Substansi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="luaran-tab" data-bs-toggle="tab" data-bs-target="#luaran" type="button" role="tab">
                            <i class="bi bi-journal-check me-1"></i> 4. Target Luaran
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="rab-tab" data-bs-toggle="tab" data-bs-target="#rab" type="button" role="tab">
                            <i class="bi bi-cash-stack me-1"></i> 5. RAB
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="mitra-tab" data-bs-toggle="tab" data-bs-target="#mitra" type="button" role="tab">
                            <i class="bi bi-building-check me-1"></i> 6. Mitra Kerjasama
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="berkas-tab" data-bs-toggle="tab" data-bs-target="#berkas" type="button" role="tab">
                            <i class="bi bi-paperclip me-1"></i> 7. Dokumen Pendukung
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-4 bg-light" style="border-bottom-left-radius:12px;border-bottom-right-radius:12px;">
                <div class="tab-content" id="proposalTabsContent">
                    
                    <!-- TAB 1: IDENTITAS -->
                    <div class="tab-pane fade show active" id="identitas" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <form action="{{ route('dosen.penelitian.usulan.update', $proposal->id_proposal) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Judul Proposal Penelitian</label>
                                        <textarea name="judul" class="form-control form-control-lg" rows="2" required>{{ old('judul', $proposal->judul) }}</textarea>
                                    </div>

                                    <div class="row g-4 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Skema Penelitian</label>
                                            <select name="id_skema" class="form-select" required>
                                                @foreach($skemas as $sk)
                                                    <option value="{{ $sk->id_skema }}" {{ old('id_skema', $proposal->id_skema) == $sk->id_skema ? 'selected' : '' }}>{{ $sk->nama_skema }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Pendanaan</label>
                                            <select name="id_tahun" class="form-select" required>
                                                @foreach($tahuns as $th)
                                                    <option value="{{ $th->id_tahun }}" {{ old('id_tahun', $proposal->id_tahun) == $th->id_tahun ? 'selected' : '' }}>{{ $th->tahun }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Bidang Fokus</label>
                                            <select name="id_bidang_fokus" class="form-select" required>
                                                @foreach($bidangFokus as $bf)
                                                    <option value="{{ $bf->id_bidang }}" {{ old('id_bidang_fokus', $proposal->id_bidang_fokus) == $bf->id_bidang ? 'selected' : '' }}>{{ $bf->nama_bidang }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Rumpun Ilmu</label>
                                            <select name="id_rumpun_ilmu" class="form-select" required>
                                                @foreach($rumpunIlmus as $ri)
                                                    <optgroup label="{{ $ri->nama_rumpun }}">
                                                        <option value="{{ $ri->id_rumpun }}" {{ old('id_rumpun_ilmu', $proposal->id_rumpun_ilmu) == $ri->id_rumpun ? 'selected' : '' }}>{{ $ri->nama_rumpun }} (Umum)</option>
                                                        @foreach($ri->subRumpun as $sub)
                                                            <option value="{{ $sub->id_rumpun }}" {{ old('id_rumpun_ilmu', $proposal->id_rumpun_ilmu) == $sub->id_rumpun ? 'selected' : '' }}>-- {{ $sub->nama_rumpun }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Ruang Lingkup</label>
                                            <select name="ruang_lingkup" class="form-select" required>
                                                <option value="LOKAL" {{ old('ruang_lingkup', $proposal->ruang_lingkup) == 'LOKAL' ? 'selected' : '' }}>Lokal</option>
                                                <option value="NASIONAL" {{ old('ruang_lingkup', $proposal->ruang_lingkup) == 'NASIONAL' ? 'selected' : '' }}>Nasional</option>
                                                <option value="INTERNASIONAL" {{ old('ruang_lingkup', $proposal->ruang_lingkup) == 'INTERNASIONAL' ? 'selected' : '' }}>Internasional</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Thn Usulan</label>
                                            <input type="number" name="tahun_usulan" class="form-control" value="{{ old('tahun_usulan', $proposal->tahun_usulan) }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Thn Pelaksanaan</label>
                                            <input type="number" name="tahun_pelaksanaan" class="form-control" value="{{ old('tahun_pelaksanaan', $proposal->tahun_pelaksanaan) }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Lama (Thn)</label>
                                            <input type="number" name="lama_kegiatan" class="form-control" value="{{ old('lama_kegiatan', $proposal->lama_kegiatan) }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Target TKT <small class="text-muted fw-normal">(1-9)</small></label>
                                            <select name="target_tkt" class="form-select">
                                                <option value="">-- Pilih Level TKT --</option>
                                                @for($i = 1; $i <= 9; $i++)
                                                    <option value="{{ $i }}" {{ old('target_tkt', $proposal->target_tkt) == $i ? 'selected' : '' }}>TKT {{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tema Penelitian</label>
                                            <input type="text" name="tema_penelitian" class="form-control" placeholder="Contoh: Kecerdasan Buatan untuk Pertanian" value="{{ old('tema_penelitian', $proposal->tema_penelitian) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Topik Penelitian</label>
                                            <input type="text" name="topik_penelitian" class="form-control" placeholder="Contoh: Deteksi Penyakit Tanaman berbasis CNN" value="{{ old('topik_penelitian', $proposal->topik_penelitian) }}">
                                        </div>
                                    </div>

                                    {{-- Profil SINTA Ketua (Read-only) --}}
                                    <div class="bg-light border rounded p-3 mb-4">
                                        <h6 class="fw-bold mb-3" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b;"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Profil SINTA Ketua Pengusul</h6>
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label" style="font-size:.78rem;color:#64748b;">SINTA ID</label>
                                                <div class="form-control-plaintext fw-semibold" style="font-size:.9rem;">
                                                    @if($proposal->sinta_id_ketua)
                                                        <a href="https://sinta.kemdikbud.go.id/authors/profile/{{ $proposal->sinta_id_ketua }}" target="_blank" class="text-decoration-none">
                                                            <i class="bi bi-box-arrow-up-right me-1"></i>{{ $proposal->sinta_id_ketua }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted fst-italic">-</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" style="font-size:.78rem;color:#64748b;">Skor SINTA (3 Thn)</label>
                                                <div class="form-control-plaintext fw-semibold text-success" style="font-size:.9rem;">{{ $proposal->sinta_score_3yr_ketua ?? '-' }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" style="font-size:.78rem;color:#64748b;">Skor SINTA (Overall)</label>
                                                <div class="form-control-plaintext fw-semibold text-success" style="font-size:.9rem;">{{ $proposal->sinta_score_overall_ketua ?? '-' }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label" style="font-size:.78rem;color:#64748b;">H-Index</label>
                                                <div class="form-control-plaintext fw-semibold text-primary" style="font-size:.9rem;">{{ $proposal->h_index_ketua ?? '-' }}</div>
                                            </div>
                                        </div>
                                        <small class="text-muted d-block mt-1"><i class="bi bi-info-circle me-1"></i>Data SINTA diambil otomatis dari profil dosen. Perbarui melalui menu Profil Dosen.</small>
                                    </div>

                                    <div class="d-flex justify-content-end border-top pt-3 mt-2">
                                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Identitas</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: ANGGOTA -->
                    <div class="tab-pane fade" id="anggota" role="tabpanel">
                        
                        <!-- Anggota Dosen -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-person-badge me-2"></i>Tim Peneliti (Dosen)</h6>
                            </div>
                            <div class="card-body p-4">
                                <form action="{{ route('dosen.penelitian.usulan.anggota.dosen.store', $proposal->id_proposal) }}" method="POST" class="mb-4 bg-light p-3 rounded border">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Pilih Dosen</label>
                                            <select name="id_dosen" class="form-select" required>
                                                <option value="">-- Cari Dosen --</option>
                                                @foreach($dosens as $d)
                                                    <option value="{{ $d->id_dosen }}">{{ $d->nidn }} - {{ $d->nama_lengkap }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Peran</label>
                                            <select name="peran" class="form-select" required>
                                                <option value="ANGGOTA">Anggota Peneliti</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tugas (Opsional)</label>
                                            <input type="text" name="tugas" class="form-control" placeholder="Membantu analisa...">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i></button>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0" style="font-size:.9rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nama Dosen</th>
                                                <th>NIDN</th>
                                                <th>Peran</th>
                                                <th>Tugas</th>
                                                <th class="text-center" width="80">Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Ketua is implicit, display it first -->
                                            <tr>
                                                <td class="fw-bold">{{ $proposal->ketua->nama_lengkap }}</td>
                                                <td>{{ $proposal->ketua->nidn }}</td>
                                                <td><span class="badge bg-primary">KETUA PENGUSUL</span></td>
                                                <td>Mengkoordinasikan penelitian</td>
                                                <td class="text-center text-muted"><i class="bi bi-lock-fill"></i></td>
                                            </tr>
                                            @foreach($proposal->anggotaDosen as $anggota)
                                            <tr>
                                                <td>{{ $anggota->dosen->nama_lengkap }}</td>
                                                <td>{{ $anggota->dosen->nidn }}</td>
                                                <td><span class="badge bg-secondary">{{ $anggota->peran }}</span></td>
                                                <td>{{ $anggota->tugas ?: '-' }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('dosen.penelitian.usulan.anggota.dosen.destroy', [$proposal->id_proposal, $anggota->id_anggota]) }}" method="POST" onsubmit="return confirm('Hapus anggota dosen ini?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Anggota Mahasiswa -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold text-success"><i class="bi bi-mortarboard me-2"></i>Tim Asisten (Mahasiswa)</h6>
                            </div>
                            <div class="card-body p-4">
                                <form action="{{ route('dosen.penelitian.usulan.anggota.mahasiswa.store', $proposal->id_proposal) }}" method="POST" class="mb-4 bg-light p-3 rounded border">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Pilih Mahasiswa</label>
                                            <select name="id_mahasiswa" class="form-select" required>
                                                <option value="">-- Cari Mahasiswa --</option>
                                                @foreach($mahasiswas as $mhs)
                                                    <option value="{{ $mhs->id_mahasiswa }}">{{ $mhs->nim }} - {{ $mhs->nama_lengkap }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Peran</label>
                                            <input type="text" name="peran" class="form-control" value="Asisten Peneliti" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tugas (Opsional)</label>
                                            <input type="text" name="tugas" class="form-control" placeholder="Pengambilan data...">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="submit" class="btn btn-success w-100"><i class="bi bi-plus-lg"></i></button>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0" style="font-size:.9rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nama Mahasiswa</th>
                                                <th>NIM</th>
                                                <th>Peran</th>
                                                <th>Tugas</th>
                                                <th class="text-center" width="80">Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($proposal->anggotaNonDosen as $nonDosen)
                                            <tr>
                                                <td>{{ $nonDosen->nama_lengkap }}</td>
                                                <td>{{ $nonDosen->nim_nik }}</td>
                                                <td>{{ $nonDosen->peran }}</td>
                                                <td>{{ $nonDosen->tugas ?: '-' }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('dosen.penelitian.usulan.anggota.mahasiswa.destroy', [$proposal->id_proposal, $nonDosen->id_anggota]) }}" method="POST" onsubmit="return confirm('Hapus anggota mahasiswa ini?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3">Belum ada mahasiswa yang dilibatkan.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- TAB 3: SUBSTANSI -->
                    <div class="tab-pane fade" id="substansi" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3 d-flex align-items-center justify-content-between">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-file-earmark-richtext me-2"></i>Substansi Usulan</h6>
                                <span class="badge bg-info text-dark" style="font-size:.72rem;"><i class="bi bi-pencil-square me-1"></i>Rich Text Editor Aktif</span>
                            </div>
                            <div class="card-body p-4">
                                <form id="form-substansi" action="{{ route('dosen.penelitian.usulan.substansi.update', $proposal->id_proposal) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    {{-- Hidden inputs for CKEditor content --}}
                                    <input type="hidden" name="rumusan_masalah"    id="input-rumusan_masalah"   value="{!! htmlspecialchars($proposal->substansi->rumusan_masalah ?? '', ENT_QUOTES) !!}">
                                    <input type="hidden" name="tujuan_penelitian" id="input-tujuan_penelitian"  value="{!! htmlspecialchars($proposal->substansi->tujuan_penelitian ?? '', ENT_QUOTES) !!}">
                                    <input type="hidden" name="tinjauan_pustaka"  id="input-tinjauan_pustaka"   value="{!! htmlspecialchars($proposal->substansi->tinjauan_pustaka ?? '', ENT_QUOTES) !!}">
                                    <input type="hidden" name="metode_penelitian" id="input-metode_penelitian"  value="{!! htmlspecialchars($proposal->substansi->metode_penelitian ?? '', ENT_QUOTES) !!}">
                                    <input type="hidden" name="uraian_kegiatan"   id="input-uraian_kegiatan"    value="{!! htmlspecialchars($proposal->substansi->uraian_kegiatan ?? '', ENT_QUOTES) !!}">

                                    <div class="row g-3 mb-4 bg-light p-3 border rounded">
                                        <div class="col-md-12 mb-2">
                                            <h6 class="fw-bold mb-0 text-primary" style="font-size:.9rem;"><i class="bi bi-people-fill me-2"></i>Kelompok Riset</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Kelompok Riset</label>
                                            <input type="text" name="nama_kelompok_riset" class="form-control" placeholder="Contoh: AI in Agriculture Research Group" value="{{ old('nama_kelompok_riset', $proposal->kelompokRiset->nama_kelompok ?? '') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Deskripsi Kelompok Riset</label>
                                            <input type="text" name="deskripsi_kelompok_riset" class="form-control" placeholder="Singkat tentang fokus riset kelompok" value="{{ old('deskripsi_kelompok_riset', $proposal->kelompokRiset->deskripsi ?? '') }}">
                                        </div>
                                    </div>

                                    @php
                                        $substansiFields = [
                                            ['id'=>'rumusan_masalah',    'label'=>'A. Latar Belakang & Rumusan Masalah',    'icon'=>'bi-question-circle',    'hint'=>'Jelaskan latar belakang permasalahan, identifikasi gap riset, dan rumuskan masalah secara spesifik.'],
                                            ['id'=>'tujuan_penelitian',  'label'=>'B. Tujuan Penelitian',                    'icon'=>'bi-bullseye',           'hint'=>'Uraikan tujuan yang ingin dicapai dari penelitian ini secara konkrit dan terukur.'],
                                            ['id'=>'tinjauan_pustaka',   'label'=>'C. Tinjauan Pustaka & State of the Art',  'icon'=>'bi-book',               'hint'=>'Kajian literatur terkini, posisi penelitian terhadap riset yang sudah ada, serta kebaruan.'],
                                            ['id'=>'metode_penelitian',  'label'=>'D. Metode Penelitian',                    'icon'=>'bi-diagram-3',          'hint'=>'Jelaskan pendekatan, desain, tahapan, dan teknik analisis yang digunakan.'],
                                            ['id'=>'uraian_kegiatan',    'label'=>'E. Jadwal & Uraian Kegiatan',              'icon'=>'bi-calendar3',          'hint'=>'Rencana kegiatan per bulan atau per tahap selama periode penelitian berlangsung.'],
                                        ];
                                    @endphp

                                    @foreach($substansiFields as $field)
                                    <div class="mb-4 substansi-block">
                                        <label class="form-label fw-bold d-flex align-items-center gap-2" style="font-size:.875rem;color:#1e293b;">
                                            <span class="text-primary"><i class="bi {{ $field['icon'] }}"></i></span>
                                            {{ $field['label'] }}
                                        </label>
                                        <small class="text-muted d-block mb-2" style="font-size:.78rem;">{{ $field['hint'] }}</small>
                                        {{-- CKEditor textarea container --}}
                                        <div id="editor-{{ $field['id'] }}"></div>
                                    </div>
                                    @endforeach

                                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2">
                                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Klik Simpan setelah selesai mengisi semua bagian.</small>
                                        <button type="submit" class="btn btn-primary px-4" id="btn-simpan-substansi">
                                            <i class="bi bi-save me-1"></i> Simpan Substansi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 4: LUARAN -->
                    <div class="tab-pane fade" id="luaran" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-journal-check me-2"></i>Target Luaran Penelitian</h6>
                            </div>
                            <div class="card-body p-4">
                                <form action="{{ route('dosen.penelitian.usulan.luaran.store', $proposal->id_proposal) }}" method="POST" class="mb-4 bg-light p-3 rounded border">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Jenis Luaran <span class="text-danger">*</span></label>
                                            <select name="id_jenis_luaran" class="form-select" required>
                                                <option value="">-- Pilih Jenis Luaran --</option>
                                                @foreach($jenisLuarans as $jl)
                                                    <option value="{{ $jl->id_jenis_luaran }}">{{ $jl->nama_luaran }} ({{ $jl->kategori }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Target Luaran (Jurnal/Paten/Buku)</label>
                                            <input type="text" name="target" class="form-control" placeholder="Contoh: Publikasi Jurnal Internasional Q2..." required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Ke</label>
                                            <input type="number" name="tahun_ke" class="form-control" value="1" min="1" max="5" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Bidang Strategis</label>
                                            <select name="id_bidang_strategis" class="form-select">
                                                <option value="">-- Opsional --</option>
                                                @foreach($bidangStrategis as $bs)
                                                    <option value="{{ $bs->id_strategis }}">{{ $bs->nama_strategis }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-11">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Keterangan</label>
                                            <input type="text" name="keterangan" class="form-control" placeholder="Opsional...">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i></button>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0" style="font-size:.9rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Jenis Luaran</th>
                                                <th>Target Luaran</th>
                                                <th class="text-center" width="100">Tahun Ke</th>
                                                <th>Bidang Strategis</th>
                                                <th>Keterangan</th>
                                                <th class="text-center" width="80">Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($proposal->luaran as $luaran)
                                            <tr>
                                                <td>
                                                    <span class="badge {{ ($luaran->jenisLuaran->kategori ?? '') == 'WAJIB' ? 'bg-danger' : 'bg-info text-dark' }}">
                                                        {{ $luaran->jenisLuaran->nama_luaran ?? '-' }}
                                                    </span>
                                                </td>
                                                <td class="fw-bold">{{ $luaran->target }}</td>
                                                <td class="text-center">{{ $luaran->tahun_ke }}</td>
                                                <td><small class="text-muted">{{ $luaran->bidangStrategis->nama_strategis ?? '-' }}</small></td>
                                                <td>{{ $luaran->keterangan ?: '-' }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('dosen.penelitian.usulan.luaran.destroy', [$proposal->id_proposal, $luaran->id_klp_luaran]) }}" method="POST" onsubmit="return confirm('Hapus luaran ini?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-3">Belum ada target luaran.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 5: RAB -->
                    <div class="tab-pane fade" id="rab" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-cash-stack me-2"></i>Rincian Anggaran Biaya (RAB)</h6>
                            </div>
                            <div class="card-body p-4">
                                <div class="alert alert-info border-0 shadow-sm" style="border-radius:8px;font-size:.85rem;">
                                    <i class="bi bi-info-circle-fill me-2"></i><strong>Langkah 1:</strong> Tentukan total dana usulan per tahun. <strong>Langkah 2:</strong> Masukkan rincian item pengeluaran (RAB) di bawahnya. Total biaya RAB akan dihitung otomatis.
                                </div>

                                {{-- Rekap Dana Usulan --}}
                                <div class="bg-white border rounded p-4 mb-4 shadow-sm">
                                    <h6 class="fw-bold mb-3 text-secondary" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.04em;"><i class="bi bi-wallet2 me-2"></i>Rekap Dana Usulan Per Tahun</h6>
                                    <form action="{{ route('dosen.penelitian.usulan.dana.store', $proposal->id_proposal) }}" method="POST" class="mb-3 bg-light p-3 rounded border">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Ke</label>
                                                <input type="number" name="tahun_ke" class="form-control" value="1" min="1" max="5" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Total Dana Diusulkan (Rp)</label>
                                                <input type="number" name="total_dana" class="form-control" placeholder="Misal: 50000000" min="0" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Keterangan</label>
                                                <input type="text" name="keterangan" class="form-control" placeholder="Opsional...">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i></button>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-0" style="font-size:.9rem;">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="text-center" width="100">Tahun Ke</th>
                                                    <th class="text-end">Total Dana Diusulkan</th>
                                                    <th>Keterangan</th>
                                                    <th class="text-center" width="80">Hapus</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($proposal->danaDiusulkan as $dana)
                                                <tr>
                                                    <td class="text-center fw-bold">{{ $dana->tahun_ke }}</td>
                                                    <td class="text-end text-success fw-bold">Rp {{ number_format($dana->total_dana, 0, ',', '.') }}</td>
                                                    <td>{{ $dana->keterangan ?: '-' }}</td>
                                                    <td class="text-center">
                                                        <form action="{{ route('dosen.penelitian.usulan.dana.destroy', [$proposal->id_proposal, $dana->id_dana]) }}" method="POST" onsubmit="return confirm('Hapus dana usulan ini?');">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-3">Belum ada dana usulan.</td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <h6 class="fw-bold mb-3 text-secondary" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.04em;"><i class="bi bi-list-check me-2"></i>Rincian Anggaran (Detail RAB)</h6>
                                <form action="{{ route('dosen.penelitian.usulan.rab.store', $proposal->id_proposal) }}" method="POST" class="mb-4 bg-light p-3 rounded border">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Kelompok RAB</label>
                                            <select name="kelompok" class="form-select" required>
                                                <option value="Honorarium">Honorarium</option>
                                                <option value="Bahan/Peralatan">Bahan/Peralatan Habis Pakai</option>
                                                <option value="Perjalanan">Perjalanan (Transport/Akomodasi)</option>
                                                <option value="Sewa">Sewa / Pemakaian Fasilitas</option>
                                                <option value="Lain-lain">Lain-lain (Publikasi/Pelaporan)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Komponen / Item</label>
                                            <input type="text" name="komponen" class="form-control mb-2" placeholder="Komponen (Misal: Honor Pembantu Peneliti)" required>
                                            <input type="text" name="item" class="form-control" placeholder="Detail Item (Misal: 2 Orang x 3 Bulan)" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Vol & Satuan</label>
                                            <input type="number" name="volume" step="0.1" class="form-control mb-2" value="1" min="0.1" required>
                                            <input type="text" name="satuan" class="form-control" placeholder="Satuan (Jam/Hari/Paket)" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Harga Satuan (Rp)</label>
                                            <input type="number" name="harga_satuan" class="form-control" placeholder="100000" min="0" required>
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100" style="height:38px;"><i class="bi bi-plus-lg"></i></button>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0" style="font-size:.9rem;">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th>Kelompok</th>
                                                <th>Komponen & Item</th>
                                                <th>Vol</th>
                                                <th>Satuan</th>
                                                <th>Harga Satuan (Rp)</th>
                                                <th>Total (Rp)</th>
                                                <th width="70">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $grandTotal = 0; @endphp
                                            @forelse($proposal->rab as $rab)
                                                @php $grandTotal += $rab->total; @endphp
                                            <tr>
                                                <td><span class="badge bg-secondary">{{ $rab->kelompok }}</span></td>
                                                <td>
                                                    <div class="fw-bold">{{ $rab->komponen }}</div>
                                                    <div class="text-muted" style="font-size:.8rem;">{{ $rab->item }}</div>
                                                </td>
                                                <td class="text-center">{{ $rab->volume }}</td>
                                                <td class="text-center">{{ $rab->satuan }}</td>
                                                <td class="text-end">{{ number_format($rab->harga_satuan, 0, ',', '.') }}</td>
                                                <td class="text-end fw-bold text-success">{{ number_format($rab->total, 0, ',', '.') }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('dosen.penelitian.usulan.rab.destroy', [$proposal->id_proposal, $rab->id_rab]) }}" method="POST" onsubmit="return confirm('Hapus item RAB ini?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-3">Belum ada item anggaran.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                        <tfoot class="table-light fw-bold text-end">
                                            <tr>
                                                <td colspan="5">GRAND TOTAL (Rp)</td>
                                                <td class="text-primary fs-6">{{ number_format($grandTotal, 0, ',', '.') }}</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 7: BERKAS -->
                    <div class="tab-pane fade" id="berkas" role="tabpanel">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-header bg-white border-bottom p-3">
                                        <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-paperclip me-2"></i>Upload Dokumen Pendukung</h6>
                                    </div>
                                    <div class="card-body p-4">
                                        <form action="{{ route('dosen.penelitian.usulan.berkas.store', $proposal->id_proposal) }}" method="POST" enctype="multipart/form-data" class="mb-4 bg-light p-4 rounded border">
                                            @csrf
                                            @php
                                                $docProposal = $proposal->dokumen->where('jenis_dokumen', 'PROPOSAL_LENGKAP')->first();
                                                $docArtikel = $proposal->dokumen->where('jenis_dokumen', 'ARTIKEL')->first();
                                                $docLain = $proposal->dokumen->where('jenis_dokumen', 'DOKUMEN_LAIN')->first();
                                            @endphp

                                            <div class="row g-4">
                                                <div class="col-md-12">
                                                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">1. File Proposal Lengkap (PDF) <span class="text-danger">*</span></label>
                                                    <input type="file" name="file_proposal" class="form-control" accept="application/pdf" {{ $docProposal ? '' : 'required' }}>
                                                    <small class="text-muted d-block mt-1">Maksimal 10MB. Jika sudah ada file, upload lagi untuk mengganti.</small>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">2. URL Artikel Jurnal (Opsional)</label>
                                                    <input type="url" name="url_artikel" class="form-control" placeholder="https://..." value="{{ $docArtikel->url_artikel ?? '' }}">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">3. Upload Artikel (PDF, Opsional)</label>
                                                    <input type="file" name="file_artikel" class="form-control" accept="application/pdf">
                                                    <small class="text-muted d-block mt-1">Maksimal 5MB.</small>
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">4. Dokumen Pendukung Lainnya (PDF/ZIP/RAR, Opsional)</label>
                                                    <input type="file" name="file_lainnya" class="form-control" accept=".pdf,.zip,.rar">
                                                    <small class="text-muted d-block mt-1">Maksimal 10MB.</small>
                                                </div>
                                            </div>

                                            <div class="mt-4 pt-3 border-top text-end">
                                                <button class="btn btn-primary" type="submit"><i class="bi bi-cloud-arrow-up me-1"></i> Simpan / Upload Berkas</button>
                                            </div>
                                        </form>

                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-0" style="font-size:.9rem;">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Jenis Dokumen</th>
                                                        <th>Nama File</th>
                                                        <th class="text-center" width="100">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold">Proposal Lengkap <span class="text-danger">*</span></td>
                                                        <td>
                                                            @if($docProposal)
                                                                <a href="{{ asset('storage/' . $docProposal->file_path) }}" target="_blank" class="text-decoration-none">
                                                                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> {{ basename($docProposal->file_path) }}
                                                                </a>
                                                            @else
                                                                <span class="text-muted fst-italic">Belum diunggah</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($docProposal)
                                                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> OKE</span>
                                                            @else
                                                                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> KOSONG</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Artikel Jurnal</td>
                                                        <td>
                                                            @if($docArtikel && $docArtikel->url_artikel)
                                                                <div class="mb-1"><a href="{{ $docArtikel->url_artikel }}" target="_blank"><i class="bi bi-link-45deg"></i> {{ $docArtikel->url_artikel }}</a></div>
                                                            @endif
                                                            @if($docArtikel && $docArtikel->file_path)
                                                                <div>
                                                                    <a href="{{ asset('storage/' . $docArtikel->file_path) }}" target="_blank" class="text-decoration-none">
                                                                        <i class="bi bi-file-earmark-pdf text-danger me-1"></i> {{ basename($docArtikel->file_path) }}
                                                                    </a>
                                                                </div>
                                                            @endif
                                                            @if(!$docArtikel || (!$docArtikel->url_artikel && !$docArtikel->file_path))
                                                                <span class="text-muted fst-italic">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($docArtikel && ($docArtikel->url_artikel || $docArtikel->file_path))
                                                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> OKE</span>
                                                            @else
                                                                <span class="badge bg-secondary">OPSIONAL</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Dokumen Lainnya</td>
                                                        <td>
                                                            @if($docLain)
                                                                <a href="{{ asset('storage/' . $docLain->file_path) }}" target="_blank" class="text-decoration-none">
                                                                    <i class="bi bi-file-earmark-arrow-down text-primary me-1"></i> {{ basename($docLain->file_path) }}
                                                                </a>
                                                            @else
                                                                <span class="text-muted fst-italic">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($docLain)
                                                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> OKE</span>
                                                            @else
                                                                <span class="badge bg-secondary">OPSIONAL</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-5">
                                <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg, #f8fafc, #f1f5f9);">
                                    <div class="card-body p-4 text-center">
                                        <i class="bi bi-send-check text-success" style="font-size:3rem;"></i>
                                        <h5 class="fw-bold mt-3 mb-2" style="color:#1e293b;">Pengajuan Final</h5>
                                        <p class="text-muted mb-4" style="font-size:.9rem;">Pastikan seluruh data dari Identitas, Anggota, Substansi, Luaran, RAB, hingga File Proposal telah terisi dengan benar. Proposal yang telah diajukan tidak dapat diubah kembali.</p>
                                        
                                        <form id="form-submit-proposal"
                                            action="{{ route('dosen.penelitian.usulan.submit', $proposal->id_proposal) }}"
                                            method="POST"
                                            onsubmit="return handleSubmitProposal(this);">
                                            @csrf
                                            <button type="submit" id="btn-submit-proposal" class="btn btn-success btn-lg w-100 fw-bold" style="border-radius:10px;">
                                                <i class="bi bi-send-fill me-2"></i> Ajukan Proposal Sekarang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 6: MITRA KERJASAMA (posisi HTML setelah berkas, terhubung via data-bs-target) -->
                    <div class="tab-pane fade" id="mitra" role="tabpanel">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-building-check me-2"></i>Mitra Kerjasama Penelitian</h6>
                            </div>
                            <div class="card-body p-4">
                                <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius:8px;font-size:.85rem;">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    <strong>Opsional.</strong> Isi jika penelitian ini melibatkan mitra eksternal (institusi, perusahaan, atau lembaga lain). Mitra dapat berperan sebagai mitra pelaksana, pengguna hasil, atau investor pendanaan.
                                </div>

                                <form action="{{ route('dosen.penelitian.usulan.mitra.store', $proposal->id_proposal) }}" method="POST" enctype="multipart/form-data" class="mb-4 bg-light p-4 rounded-3 border">
                                    @csrf
                                    <h6 class="fw-bold mb-3 text-secondary" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.04em;">Tambah Mitra Baru</h6>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Mitra / PIC <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_mitra" class="form-control" placeholder="Nama kontak person" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Institusi / Lembaga <span class="text-danger">*</span></label>
                                            <input type="text" name="institusi" class="form-control" placeholder="PT. XYZ / Dinas ABC" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Surel (Email)</label>
                                            <input type="email" name="surel" class="form-control" placeholder="kontak@institusi.id">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Alamat Institusi</label>
                                            <input type="text" name="alamat_institusi" class="form-control" placeholder="Jl. Contoh No. 1, Kota">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Dana Kontribusi (Rp)</label>
                                            <input type="number" name="dana_kontribusi" class="form-control" placeholder="0" min="0" value="0">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Keterangan</label>
                                            <input type="text" name="keterangan" class="form-control" placeholder="Mitra Pelaksana / Pengguna Hasil">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">
                                                <i class="bi bi-file-earmark-check me-1"></i>Surat Kesanggupan Mitra
                                                <small class="text-muted fw-normal">(PDF, maks. 5MB — Opsional)</small>
                                            </label>
                                            <input type="file" name="surat_kesanggupan" class="form-control" accept="application/pdf">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="bi bi-plus-circle me-1"></i>Tambah Mitra
                                        </button>
                                    </div>
                                </form>

                                {{-- Daftar mitra --}}
                                @if($proposal->mitra->count())
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle mb-0" style="font-size:.9rem;">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="30">#</th>
                                                <th>Nama Mitra / Institusi</th>
                                                <th>Kontak</th>
                                                <th class="text-center">Surat Kesanggupan</th>
                                                <th class="text-end">Dana Kontribusi</th>
                                                <th>Keterangan</th>
                                                <th class="text-center" width="80">Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($proposal->mitra as $i => $mitra)
                                            <tr>
                                                <td class="text-center text-muted">{{ $i+1 }}</td>
                                                <td>
                                                    <div class="fw-semibold">{{ $mitra->nama_mitra }}</div>
                                                    <small class="text-muted"><i class="bi bi-building me-1"></i>{{ $mitra->institusi }}</small>
                                                    @if($mitra->alamat_institusi)
                                                        <div class="text-muted" style="font-size:.75rem;"><i class="bi bi-geo-alt me-1"></i>{{ $mitra->alamat_institusi }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($mitra->surel)
                                                        <a href="mailto:{{ $mitra->surel }}" class="text-decoration-none small"><i class="bi bi-envelope me-1"></i>{{ $mitra->surel }}</a>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($mitra->surat_kesanggupan_path)
                                                        <a href="{{ asset('storage/' . $mitra->surat_kesanggupan_path) }}" target="_blank" class="btn btn-sm btn-outline-success" title="Unduh Surat Kesanggupan">
                                                            <i class="bi bi-file-earmark-pdf"></i> Lihat
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border">Belum Upload</span>
                                                    @endif
                                                </td>
                                                <td class="text-end fw-semibold text-success">
                                                    Rp {{ number_format($mitra->dana_kontribusi, 0, ',', '.') }}
                                                </td>
                                                <td>{{ $mitra->keterangan ?: '-' }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('dosen.penelitian.usulan.mitra.destroy', [$proposal->id_proposal, $mitra->id_mitra]) }}" method="POST" onsubmit="return confirm('Hapus mitra ini?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-light fw-bold text-end">
                                            <tr>
                                                <td colspan="4">Total Dana Kontribusi Mitra</td>
                                                <td class="text-success">Rp {{ number_format($proposal->mitra->sum('dana_kontribusi'), 0, ',', '.') }}</td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                @else
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-building-x" style="font-size:2.5rem;"></i>
                                    <p class="mt-2 mb-0">Belum ada mitra yang ditambahkan.<br><small>Kerjasama mitra bersifat opsional sesuai kebutuhan penelitian.</small></p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    // ─── CKEditor instances ────────────────────────────────────────────────────
    const ckeditorInstances = {};
    const substansiFields = [
        'rumusan_masalah',
        'tujuan_penelitian',
        'tinjauan_pustaka',
        'metode_penelitian',
        'uraian_kegiatan',
    ];
    let ckeditorInitialized = false;

    function initCKEditors() {
        if (ckeditorInitialized) return;
        ckeditorInitialized = true;

        substansiFields.forEach(function(fieldId) {
            const editorEl = document.getElementById('editor-' + fieldId);
            if (!editorEl) return;

            const hiddenInput = document.getElementById('input-' + fieldId);
            const savedContent = hiddenInput ? hiddenInput.value : '';

            ClassicEditor
                .create(editorEl, {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', '|',
                            'alignment', '|',
                            'bulletedList', 'numberedList', '|',
                            'indent', 'outdent', '|',
                            'link', 'blockQuote', 'insertTable', '|',
                            'codeBlock', 'horizontalLine', '|',
                            'undo', 'redo'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    table: {
                        contentToolbar: [
                            'tableColumn', 'tableRow', 'mergeTableCells',
                            'tableCellProperties', 'tableProperties'
                        ]
                    },
                    placeholder: 'Tulis isi bagian ini di sini…',
                })
                .then(editor => {
                    if (savedContent && savedContent.trim() !== '') {
                        editor.setData(savedContent);
                    }
                    ckeditorInstances[fieldId] = editor;
                })
                .catch(error => console.error('CKEditor [' + fieldId + '] error:', error));
        });
    }

    document.addEventListener("DOMContentLoaded", function() {

        // ── Inisialisasi CKEditor saat tab Substansi pertama kali diklik ────────
        const substansiTabBtn = document.getElementById('substansi-tab');
        if (substansiTabBtn) {
            substansiTabBtn.addEventListener('shown.bs.tab', function() {
                initCKEditors();
            });
            if (substansiTabBtn.classList.contains('active')) {
                initCKEditors();
            }
        }

        // ── On form submit: salin konten CKEditor ke hidden inputs ──────────────
        const form = document.getElementById('form-substansi');
        if (form) {
            form.addEventListener('submit', function(e) {
                substansiFields.forEach(function(fieldId) {
                    const editor = ckeditorInstances[fieldId];
                    const input = document.getElementById('input-' + fieldId);
                    if (editor && input) {
                        input.value = editor.getData();
                    }
                });
            });
        }

        // ── Active tab retention from session ──────────────────────────────────
        @if(session('active_tab'))
            let tabId = '{{ session('active_tab') }}-tab';
            let tabElement = document.getElementById(tabId);
            if(tabElement) {
                let tab = new bootstrap.Tab(tabElement);
                tab.show();
            }
        @endif

        // ── Warna tab aktif ────────────────────────────────────────────────────
        document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function (event) {
                document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn => {
                    btn.classList.remove('text-primary');
                    btn.classList.add('text-secondary');
                    btn.style.color = '';
                });
                event.target.classList.remove('text-secondary');
                event.target.style.color = '#3b82f6';
            });
        });

        let activeTab = document.querySelector('button[data-bs-toggle="tab"].active');
        if(activeTab) {
            activeTab.classList.remove('text-secondary');
            activeTab.style.color = '#3b82f6';
        }
    });

    function handleSubmitProposal(form) {
        if (!confirm('Apakah Anda yakin ingin mengajukan proposal ini sekarang? Proses ini tidak bisa dibatalkan.')) {
            return false;
        }
        var btn = document.getElementById('btn-submit-proposal');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Mengajukan...';
        return true;
    }
</script>
@endpush
