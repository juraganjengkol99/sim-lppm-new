@extends('layouts.admin')

@section('title', 'Lengkapi Usulan Pengabdian')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dosen.pengabdian.usulan.index') }}">Usulan Proposal</a></li>
    <li class="breadcrumb-item active">Edit Borang</li>
@endsection

@push('styles')
<style>
    .substansi-block .ck-editor__editable {
        min-height: 200px;
        font-family: 'Poppins', sans-serif;
        font-size: .9rem;
        line-height: 1.75;
        color: #1e293b;
    }
    .substansi-block .ck-toolbar {
        border-radius: 8px 8px 0 0 !important;
        background: #f8fafc !important;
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
                        <button type="button" class="btn btn-success" style="border-radius:8px;" onclick="document.getElementById('berkas-tab').click();">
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
                        <button class="nav-link fw-bold px-4 py-3 text-secondary" id="berkas-tab" data-bs-toggle="tab" data-bs-target="#berkas" type="button" role="tab">
                            <i class="bi bi-paperclip me-1"></i> 6. Dokumen Pendukung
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
                                <form action="{{ route('dosen.pengabdian.usulan.update', $proposal->id_proposal) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Judul Proposal Pengabdian</label>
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
                                <form action="{{ route('dosen.pengabdian.usulan.anggota.dosen.store', $proposal->id_proposal) }}" method="POST" class="mb-4 bg-light p-3 rounded border">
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
                                                    <form action="{{ route('dosen.pengabdian.usulan.anggota.dosen.destroy', [$proposal->id_proposal, $anggota->id_anggota]) }}" method="POST" onsubmit="return confirm('Hapus anggota dosen ini?');">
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
                                <form action="{{ route('dosen.pengabdian.usulan.anggota.mahasiswa.store', $proposal->id_proposal) }}" method="POST" class="mb-4 bg-light p-3 rounded border">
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
                                                    <form action="{{ route('dosen.pengabdian.usulan.anggota.mahasiswa.destroy', [$proposal->id_proposal, $nonDosen->id_anggota]) }}" method="POST" onsubmit="return confirm('Hapus anggota mahasiswa ini?');">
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
                                <span class="badge bg-info text-dark" style="font-size:.72rem;"><i class="bi bi-pencil-square me-1"></i>CKEditor Aktif</span>
                            </div>
                            <div class="card-body p-4">
                                <form id="form-substansi" action="{{ route('dosen.pengabdian.usulan.substansi.update', $proposal->id_proposal) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    {{-- Hidden inputs for CKEditor content --}}
                                    <input type="hidden" name="rumusan_masalah"   id="input-rumusan_masalah"  value="{!! htmlspecialchars($proposal->substansi->rumusan_masalah ?? '', ENT_QUOTES) !!}">
                                    <input type="hidden" name="tujuan_penelitian" id="input-tujuan_penelitian" value="{!! htmlspecialchars($proposal->substansi->tujuan_penelitian ?? '', ENT_QUOTES) !!}">
                                    <input type="hidden" name="tinjauan_pustaka"  id="input-tinjauan_pustaka"  value="{!! htmlspecialchars($proposal->substansi->tinjauan_pustaka ?? '', ENT_QUOTES) !!}">
                                    <input type="hidden" name="metode_penelitian" id="input-metode_penelitian" value="{!! htmlspecialchars($proposal->substansi->metode_penelitian ?? '', ENT_QUOTES) !!}">
                                    <input type="hidden" name="uraian_kegiatan"   id="input-uraian_kegiatan"   value="{!! htmlspecialchars($proposal->substansi->uraian_kegiatan ?? '', ENT_QUOTES) !!}">

                                    @php
                                        $substansiFields = [
                                            ['id'=>'rumusan_masalah',    'label'=>'A. Latar Belakang & Rumusan Masalah',    'icon'=>'bi-question-circle', 'hint'=>'Jelaskan latar belakang permasalahan dan rumuskan masalah secara spesifik.'],
                                            ['id'=>'tujuan_penelitian',  'label'=>'B. Tujuan Pengabdian',                    'icon'=>'bi-bullseye',        'hint'=>'Uraikan tujuan yang ingin dicapai dari kegiatan pengabdian ini.'],
                                            ['id'=>'tinjauan_pustaka',   'label'=>'C. Tinjauan Pustaka & State of the Art',  'icon'=>'bi-book',            'hint'=>'Kajian literatur terkini dan posisi pengabdian terhadap riset yang sudah ada.'],
                                            ['id'=>'metode_penelitian',  'label'=>'D. Metode Pengabdian',                    'icon'=>'bi-diagram-3',       'hint'=>'Jelaskan pendekatan, tahapan, dan teknik pelaksanaan pengabdian.'],
                                            ['id'=>'uraian_kegiatan',    'label'=>'E. Jadwal & Uraian Kegiatan',              'icon'=>'bi-calendar3',       'hint'=>'Rencana kegiatan per bulan atau per tahap selama periode pengabdian.'],
                                        ];
                                    @endphp

                                    @foreach($substansiFields as $field)
                                    <div class="mb-4 substansi-block">
                                        <label class="form-label fw-bold d-flex align-items-center gap-2" style="font-size:.875rem;color:#1e293b;">
                                            <span class="text-primary"><i class="bi {{ $field['icon'] }}"></i></span>
                                            {{ $field['label'] }}
                                        </label>
                                        <small class="text-muted d-block mb-2" style="font-size:.78rem;">{{ $field['hint'] }}</small>
                                        <div id="editor-{{ $field['id'] }}"></div>
                                    </div>
                                    @endforeach

                                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2">
                                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Klik Simpan setelah selesai mengisi semua bagian.</small>
                                        <button type="submit" class="btn btn-primary px-4">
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
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-journal-check me-2"></i>Target Luaran Pengabdian</h6>
                            </div>
                            <div class="card-body p-4">
                                <form action="{{ route('dosen.pengabdian.usulan.luaran.store', $proposal->id_proposal) }}" method="POST" class="mb-4 bg-light p-3 rounded border">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Target Luaran (Jurnal/Paten/Buku)</label>
                                            <input type="text" name="target" class="form-control" placeholder="Contoh: Publikasi Jurnal Internasional Q2..." required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Ke</label>
                                            <input type="number" name="tahun_ke" class="form-control" value="1" min="1" max="5" required>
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
                                                <th>Target Luaran</th>
                                                <th class="text-center" width="100">Tahun Ke</th>
                                                <th>Keterangan</th>
                                                <th class="text-center" width="80">Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($proposal->luaran as $luaran)
                                            <tr>
                                                <td class="fw-bold">{{ $luaran->target }}</td>
                                                <td class="text-center">{{ $luaran->tahun_ke }}</td>
                                                <td>{{ $luaran->keterangan ?: '-' }}</td>
                                                <td class="text-center">
                                                    <form action="{{ route('dosen.pengabdian.usulan.luaran.destroy', [$proposal->id_proposal, $luaran->id_klp_luaran]) }}" method="POST" onsubmit="return confirm('Hapus luaran ini?');">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-3">Belum ada target luaran.</td>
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
                                    <i class="bi bi-info-circle-fill me-2"></i>Masukkan rincian item pengeluaran. Total biaya akan dihitung secara otomatis (Volume x Harga Satuan).
                                </div>
                                <form action="{{ route('dosen.pengabdian.usulan.rab.store', $proposal->id_proposal) }}" method="POST" class="mb-4 bg-light p-3 rounded border">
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
                                                    <form action="{{ route('dosen.pengabdian.usulan.rab.destroy', [$proposal->id_proposal, $rab->id_rab]) }}" method="POST" onsubmit="return confirm('Hapus item RAB ini?');">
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

                    <!-- TAB 6: BERKAS -->
                    <div class="tab-pane fade" id="berkas" role="tabpanel">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-header bg-white border-bottom p-3">
                                        <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-paperclip me-2"></i>Upload Dokumen Pendukung</h6>
                                    </div>
                                    <div class="card-body p-4">
                                        <form action="{{ route('dosen.pengabdian.usulan.berkas.store', $proposal->id_proposal) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">File Proposal Lengkap (PDF) <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="file" name="file_proposal" class="form-control" accept="application/pdf" required>
                                                    <button class="btn btn-primary" type="submit"><i class="bi bi-upload me-1"></i> Upload</button>
                                                </div>
                                                <small class="text-muted">Maksimal ukuran file 10MB.</small>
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
                                                    @php
                                                        $doc = $proposal->dokumen->where('jenis_dokumen', 'PROPOSAL_LENGKAP')->first();
                                                    @endphp
                                                    <tr>
                                                        <td class="fw-bold">Proposal Lengkap</td>
                                                        <td>
                                                            @if($doc)
                                                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-decoration-none">
                                                                    <i class="bi bi-file-earmark-pdf text-danger me-1"></i> {{ basename($doc->file_path) }}
                                                                </a>
                                                            @else
                                                                <span class="text-muted fst-italic">Belum diunggah</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($doc)
                                                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> OKE</span>
                                                            @else
                                                                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> KOSONG</span>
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
                                        
                                        <form action="{{ route('dosen.pengabdian.usulan.submit', $proposal->id_proposal) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengajukan proposal ini sekarang? Proses ini tidak bisa dibatalkan.');">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold" style="border-radius:10px;">
                                                <i class="bi bi-send-fill me-2"></i> Ajukan Proposal Sekarang
                                            </button>
                                        </form>
                                    </div>
                                </div>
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

        // ── Inisialisasi CKEditor saat tab Substansi pertama kali diklik
        const substansiTabBtn = document.getElementById('substansi-tab');
        if (substansiTabBtn) {
            substansiTabBtn.addEventListener('shown.bs.tab', function() {
                initCKEditors();
            });
            if (substansiTabBtn.classList.contains('active')) {
                initCKEditors();
            }
        }

        // ── On form submit: salin konten CKEditor ke hidden inputs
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

        // ── Active tab retention from session
        @if(session('active_tab'))
            let tabId = '{{ session('active_tab') }}-tab';
            let tabElement = document.getElementById(tabId);
            if(tabElement) {
                let tab = new bootstrap.Tab(tabElement);
                tab.show();
            }
        @endif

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
</script>
@endpush


