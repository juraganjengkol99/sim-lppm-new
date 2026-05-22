@extends('landing.layouts.app')

@section('title', 'E-Katalog Dokumen LPPM')

@section('content')
<div class="bg-primary text-white py-5" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3">E-Katalog Dokumen</h1>
        <p class="lead mb-0">Pusat Informasi dan Unduhan Dokumen Publik LPPM</p>
    </div>
</div>

<div class="container py-5 my-4">
    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-funnel"></i> Saring Dokumen</h5>
            <form action="{{ route('landing.e-katalog') }}" method="GET" id="filterForm">
                <div class="row g-3">
                    <!-- Search Input -->
                    <div class="col-lg-4 col-md-12">
                        <label class="form-label small fw-bold text-muted">Kata Kunci</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" value="{{ request('search') }}" placeholder="Cari judul atau deskripsi...">
                        </div>
                    </div>

                    <!-- Fakultas Select -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-muted" for="fakultas">Fakultas</label>
                        <select name="fakultas" id="fakultas" class="form-select">
                            <option value="">-- Semua Fakultas --</option>
                            @foreach($fakultas as $fak)
                                <option value="{{ $fak->id_unit }}" {{ request('fakultas') == $fak->id_unit ? 'selected' : '' }}>{{ $fak->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Prodi Select -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-muted" for="prodi">Program Studi</label>
                        <select name="prodi" id="prodi" class="form-select">
                            <option value="">-- Semua Prodi --</option>
                            @foreach($prodi as $pr)
                                <option value="{{ $pr->id_unit }}" data-induk="{{ $pr->id_unit_induk }}" {{ request('prodi') == $pr->id_unit ? 'selected' : '' }}>{{ $pr->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-lg-2 col-md-12 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Saring</button>
                        @if(request()->anyFilled(['search', 'fakultas', 'prodi']))
                            <a href="{{ route('landing.e-katalog') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-center" width="5%">No</th>
                            <th class="px-4 py-3" width="15%">Kategori</th>
                            <th class="px-4 py-3" width="50%">Judul Dokumen</th>
                            <th class="px-4 py-3 text-center" width="10%">Tahun</th>
                            <th class="px-4 py-3 text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokumens as $index => $dok)
                        <tr>
                            <td class="px-4 py-3 text-center text-muted">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">
                                <span class="badge bg-secondary text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">{{ $dok->kategori ?? 'Umum' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <h6 class="mb-1 fw-bold text-dark">{{ $dok->judul_dokumen }}</h6>
                                
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    @if($dok->fakultas)
                                        <span class="badge bg-primary text-white" style="font-size: 0.7rem; font-weight: 500;">
                                            <i class="bi bi-building"></i> {{ $dok->fakultas->nama_unit }}
                                        </span>
                                    @endif
                                    @if($dok->prodi)
                                        <span class="badge bg-info text-dark" style="font-size: 0.7rem; font-weight: 500;">
                                            <i class="bi bi-mortarboard"></i> {{ $dok->prodi->nama_unit }}
                                        </span>
                                    @endif
                                </div>

                                @if($dok->deskripsi)
                                    <small class="text-muted d-block">{{ Str::limit($dok->deskripsi, 120) }}</small>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center fw-bold text-muted">{{ $dok->tahun ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    @if($dok->file_path)
                                        <a href="{{ Storage::url($dok->file_path) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" target="_blank">
                                            <i class="bi bi-download"></i> Unduh File
                                        </a>
                                    @endif
                                    @if($dok->url_eksternal)
                                        <a href="{{ $dok->url_eksternal }}" class="btn btn-sm btn-outline-info rounded-pill px-3" target="_blank">
                                            <i class="bi bi-box-arrow-up-right"></i> Buka Tautan
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-3 text-secondary"></i>
                                Tidak ditemukan dokumen publik yang sesuai dengan filter.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fakultasSelect = document.getElementById('fakultas');
    const prodiSelect = document.getElementById('prodi');
    const allProdiOptions = Array.from(prodiSelect.options);

    function filterProdi() {
        const selectedFakultasId = fakultasSelect.value;
        const currentProdiValue = prodiSelect.value;

        // Clear options
        prodiSelect.innerHTML = '';

        // Filter options that are placeholders or belong to the selected faculty
        const filteredOptions = allProdiOptions.filter(option => {
            if (!option.value) return true; // Always keep the default empty option
            const indukId = option.getAttribute('data-induk');
            return !selectedFakultasId || indukId === selectedFakultasId;
        });

        // Add filtered options back to dropdown
        filteredOptions.forEach(option => prodiSelect.add(option));

        // Restore selected value if it's still available in the filtered list
        const optionExists = filteredOptions.some(option => option.value === currentProdiValue);
        prodiSelect.value = optionExists ? currentProdiValue : '';
    }

    // Trigger filter on Fakultas change
    fakultasSelect.addEventListener('change', filterProdi);

    // Initial filter run (useful if old/preset value is set)
    if (fakultasSelect.value) {
        filterProdi();
    }
});
</script>
@endsection
