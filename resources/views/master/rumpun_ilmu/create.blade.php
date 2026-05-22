@extends('layouts.admin')

@section('title', 'Tambah Rumpun Ilmu')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Master Data</li>
    <li class="breadcrumb-item"><a href="{{ route('master.rumpun-ilmu.index') }}">Rumpun Ilmu</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom p-3">
                <h5 class="mb-0 fw-bold" style="color:#1e293b;font-size:1.1rem;">Formulir Tambah Rumpun Ilmu</h5>
            </div>
            
            <form action="{{ route('master.rumpun-ilmu.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Kode Rumpun <span class="text-danger">*</span></label>
                            <input type="text" name="kode_rumpun" class="form-control @error('kode_rumpun') is-invalid @enderror" value="{{ old('kode_rumpun') }}" placeholder="Contoh: RI06" required>
                            @error('kode_rumpun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-8">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Nama Rumpun Ilmu <span class="text-danger">*</span></label>
                            <input type="text" name="nama_rumpun" class="form-control @error('nama_rumpun') is-invalid @enderror" value="{{ old('nama_rumpun') }}" placeholder="Contoh: Ilmu Komunikasi" required>
                            @error('nama_rumpun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="font-size:.85rem;color:#475569;">Rumpun Induk (Opsional)</label>
                            <select name="id_rumpun_induk" class="form-select @error('id_rumpun_induk') is-invalid @enderror">
                                <option value="">-- Tanpa Induk (Jadikan Rumpun Induk) --</option>
                                @foreach($indukRumpuns as $induk)
                                    <option value="{{ $induk->id_rumpun }}" {{ old('id_rumpun_induk') == $induk->id_rumpun ? 'selected' : '' }}>
                                        {{ $induk->kode_rumpun }} - {{ $induk->nama_rumpun }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size:.75rem;">Pilih rumpun induk jika data yang ditambahkan merupakan sub-kategori.</small>
                            @error('id_rumpun_induk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light p-3 d-flex justify-content-end gap-2 border-top" style="border-radius:0 0 12px 12px;">
                    <a href="{{ route('master.rumpun-ilmu.index') }}" class="btn btn-secondary" style="border-radius:8px;">Batal</a>
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;"><i class="bi bi-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius:12px;background:linear-gradient(135deg,#f8fafc,#f1f5f9);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#1e293b;font-size:.9rem;">
                    <i class="bi bi-info-circle-fill me-2 text-primary"></i>Petunjuk Pengisian
                </h6>
                <ul class="text-muted ps-3 mb-0" style="font-size:.85rem;line-height:1.6;">
                    <li class="mb-2"><strong>Kode Rumpun</strong> harus unik (contoh: RI06 untuk tingkat induk, RI041 untuk sub-rumpun).</li>
                    <li class="mb-2"><strong>Rumpun Induk</strong> digunakan untuk pengelompokan tingkat lanjut. Misalnya, sub-rumpun "Teknik Informatika" memiliki induk "Ilmu Teknik".</li>
                    <li>Sistem ini secara default menggunakan hirarki maksimal 2 level (Rumpun Induk -> Sub Rumpun). Oleh karena itu, hanya Rumpun Induk yang akan tampil di pilihan opsi.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
