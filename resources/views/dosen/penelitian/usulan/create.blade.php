@extends('layouts.admin')

@section('title', 'Buat Usulan Baru')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dosen.penelitian.usulan.index') }}">Usulan Proposal</a></li>
    <li class="breadcrumb-item active">Buat Baru</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <div class="alert alert-primary shadow-sm border-0" style="border-radius:12px;">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill fs-3 me-3"></i>
                <div>
                    <strong>Tahap 1: Identitas Usulan</strong><br>
                    Lengkapi identitas dasar proposal Anda terlebih dahulu. Setelah disimpan, Anda dapat melanjutkan mengisi Anggota, Substansi, RAB, dan Luaran secara bertahap.
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="mb-0 fw-bold" style="color:#1e293b;">Formulir Identitas Usulan Penelitian</h5>
            </div>
            
            <form action="{{ route('dosen.penelitian.usulan.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold" style="font-size:.9rem;color:#475569;">Judul Proposal Penelitian <span class="text-danger">*</span></label>
                        <textarea name="judul" class="form-control form-control-lg @error('judul') is-invalid @enderror" rows="3" placeholder="Masukkan judul yang spesifik dan jelas..." required>{{ old('judul') }}</textarea>
                        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Skema Penelitian <span class="text-danger">*</span></label>
                            <select name="id_skema" class="form-select @error('id_skema') is-invalid @enderror" required>
                                <option value="">-- Pilih Skema --</option>
                                @foreach($skemas as $sk)
                                    <option value="{{ $sk->id_skema }}" {{ old('id_skema') == $sk->id_skema ? 'selected' : '' }}>{{ $sk->nama_skema }} ({{ $sk->kode_skema }})</option>
                                @endforeach
                            </select>
                            @error('id_skema') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Anggaran Pendanaan <span class="text-danger">*</span></label>
                            <select name="id_tahun" class="form-select @error('id_tahun') is-invalid @enderror" required>
                                <option value="">-- Pilih Tahun --</option>
                                @foreach($tahuns as $th)
                                    <option value="{{ $th->id_tahun }}" {{ old('id_tahun') == $th->id_tahun ? 'selected' : '' }}>{{ $th->tahun }} {{ $th->keterangan ? '- '.$th->keterangan : '' }}</option>
                                @endforeach
                            </select>
                            @error('id_tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Bidang Fokus <span class="text-danger">*</span></label>
                            <select name="id_bidang_fokus" class="form-select @error('id_bidang_fokus') is-invalid @enderror" required>
                                <option value="">-- Pilih Bidang Fokus --</option>
                                @foreach($bidangFokus as $bf)
                                    <option value="{{ $bf->id_bidang }}" {{ old('id_bidang_fokus') == $bf->id_bidang ? 'selected' : '' }}>{{ $bf->nama_bidang }}</option>
                                @endforeach
                            </select>
                            @error('id_bidang_fokus') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Rumpun Ilmu <span class="text-danger">*</span></label>
                            <select name="id_rumpun_ilmu" class="form-select @error('id_rumpun_ilmu') is-invalid @enderror" required>
                                <option value="">-- Pilih Rumpun Ilmu --</option>
                                @foreach($rumpunIlmus as $ri)
                                    <optgroup label="{{ $ri->nama_rumpun }}">
                                        <option value="{{ $ri->id_rumpun }}" {{ old('id_rumpun_ilmu') == $ri->id_rumpun ? 'selected' : '' }}>{{ $ri->nama_rumpun }} (Umum)</option>
                                        @foreach($ri->subRumpun as $sub)
                                            <option value="{{ $sub->id_rumpun }}" {{ old('id_rumpun_ilmu') == $sub->id_rumpun ? 'selected' : '' }}>-- {{ $sub->nama_rumpun }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('id_rumpun_ilmu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Ruang Lingkup <span class="text-danger">*</span></label>
                            <select name="ruang_lingkup" class="form-select @error('ruang_lingkup') is-invalid @enderror" required>
                                <option value="LOKAL" {{ old('ruang_lingkup') == 'LOKAL' ? 'selected' : '' }}>Lokal</option>
                                <option value="NASIONAL" {{ old('ruang_lingkup', 'NASIONAL') == 'NASIONAL' ? 'selected' : '' }}>Nasional</option>
                                <option value="INTERNASIONAL" {{ old('ruang_lingkup') == 'INTERNASIONAL' ? 'selected' : '' }}>Internasional</option>
                            </select>
                            @error('ruang_lingkup') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Usulan <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_usulan" class="form-control" value="{{ old('tahun_usulan', date('Y')) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Tahun Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_pelaksanaan" class="form-control" value="{{ old('tahun_pelaksanaan', date('Y') + 1) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Lama Kegiatan (Tahun) <span class="text-danger">*</span></label>
                            <input type="number" name="lama_kegiatan" class="form-control" value="{{ old('lama_kegiatan', 1) }}" min="1" max="5" required>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-4 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
                    <a href="{{ route('dosen.penelitian.usulan.index') }}" class="btn btn-secondary px-4" style="border-radius:8px;">Batal</a>
                    <button type="submit" class="btn btn-primary px-4" style="border-radius:8px;"><i class="bi bi-save me-2"></i> Simpan & Lanjutkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
