@extends('layouts.admin')

@section('title', 'Monitoring Usulan')

@section('content')

{{-- Page Header --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">Monitoring Seluruh Usulan Penelitian & PkM</h5>
        <small class="text-muted">Menampilkan {{ $summary['total_filtered'] }} data sesuai filter</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.rekapitulasi.excel') }}" class="btn btn-success btn-sm fw-bold px-3 shadow-sm" style="border-radius:8px;">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
        <a href="{{ route('admin.rekapitulasi.pdf') }}" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" style="border-radius:8px;">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
    </div>
</div>

{{-- Filter Bar --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('pimpinan.laporan') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1 text-muted">Cari Judul / Ketua</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control border-start-0 ps-0" placeholder="Ketik judul atau nama...">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1 text-muted">Tahun</label>
                <select name="tahun" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $t)
                    <option value="{{ $t }}" @selected(request('tahun') == $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1 text-muted">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach($statusList as $s)
                    <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1 text-muted">Jenis</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach($jenisList as $j)
                    <option value="{{ $j }}" @selected(request('jenis') == $j)>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill fw-semibold" style="border-radius:8px;">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="{{ route('pimpinan.laporan') }}" class="btn btn-outline-secondary btn-sm px-3" style="border-radius:8px;" title="Reset Filter">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Active Filters Badges --}}
@if(request()->hasAny(['search','tahun','status','jenis']))
<div class="mb-3 d-flex gap-2 flex-wrap align-items-center">
    <span class="small text-muted">Filter aktif:</span>
    @if(request('search'))
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-search me-1"></i>{{ request('search') }}
        </span>
    @endif
    @if(request('tahun'))
        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-calendar3 me-1"></i>{{ request('tahun') }}
        </span>
    @endif
    @if(request('status'))
        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-tag me-1"></i>{{ request('status') }}
        </span>
    @endif
    @if(request('jenis'))
        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-diagram-3 me-1"></i>{{ request('jenis') }}
        </span>
    @endif
</div>
@endif

{{-- Table --}}
<div class="card border-0 shadow-sm" style="border-radius:15px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em;">
                        <th class="ps-4" style="width:50px;">No</th>
                        <th>Judul Usulan</th>
                        <th>Ketua & Unit Kerja</th>
                        <th>Skema</th>
                        <th class="text-center">Tahun</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size:.855rem;">
                    @forelse($proposals as $index => $prop)
                    <tr>
                        <td class="ps-4 text-muted">{{ $proposals->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold" style="max-width:380px;line-height:1.4;">
                                {{ $prop->judul }}
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-hash me-1"></i>{{ $prop->kode_proposal ?? 'N/A' }}
                            </small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $prop->ketua->nama_lengkap ?? '-' }}</div>
                            <small class="text-muted">{{ $prop->ketua->unitKerja->nama_unit ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border" style="font-size:.75rem;">
                                {{ $prop->skema->nama_skema ?? '-' }}
                            </span>
                            <div class="mt-1">
                                <small class="text-muted" style="font-size:.7rem;">{{ $prop->skema->jenis_skema ?? '' }}</small>
                            </div>
                        </td>
                        <td class="text-center">{{ $prop->tahun_usulan }}</td>
                        <td class="text-center">
                            @php
                                $colors = ['DISETUJUI'=>'success','DITOLAK'=>'danger','DIAJUKAN'=>'primary','DIREVIEW'=>'warning','DRAFT'=>'secondary'];
                                $color = $colors[$prop->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }} px-3 py-2" style="border-radius:6px;font-size:.72rem;">
                                {{ $prop->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-primary shadow-sm btn-detail"
                                    data-id="{{ $prop->id_proposal }}" title="Lihat Detail" style="border-radius:6px;">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="{{ route('pimpinan.proposal.cetak', $prop->id_proposal) }}"
                                    class="btn btn-sm btn-outline-danger shadow-sm" target="_blank" title="Cetak Proposal" style="border-radius:6px;">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center p-5">
                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                            <span class="text-muted">Tidak ada data yang sesuai filter.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="text-muted small">
            Menampilkan <strong>{{ $proposals->firstItem() }}–{{ $proposals->lastItem() }}</strong>
            dari <strong>{{ $proposals->total() }}</strong> data
        </div>
        {{ $proposals->links() }}
    </div>
</div>

{{-- ── DETAIL MODAL ── --}}
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold" id="modalJudul">Detail Proposal</h5>
                    <div id="modalBadges" class="mt-1 d-flex gap-2 flex-wrap"></div>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <div id="modalLoading" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary me-2"></div> Memuat data...
                </div>
                <div id="modalContent" style="display:none;">
                    {{-- Info Grid --}}
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3 text-center">
                            <div class="rounded-3 p-3 bg-light h-100">
                                <div class="text-muted small mb-1">Skema</div>
                                <div class="fw-bold small" id="d-skema">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 text-center">
                            <div class="rounded-3 p-3 bg-light h-100">
                                <div class="text-muted small mb-1">Tahun</div>
                                <div class="fw-bold" id="d-tahun">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 text-center">
                            <div class="rounded-3 p-3 bg-primary bg-opacity-10 h-100">
                                <div class="text-muted small mb-1">Total RAB</div>
                                <div class="fw-bold text-primary small" id="d-rab">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 text-center">
                            <div class="rounded-3 p-3 bg-success bg-opacity-10 h-100">
                                <div class="text-muted small mb-1">Dana Cair</div>
                                <div class="fw-bold text-success small" id="d-cair">-</div>
                            </div>
                        </div>
                    </div>

                    {{-- Identitas Peneliti --}}
                    <h6 class="fw-bold text-muted mb-2" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.05em;">
                        <i class="bi bi-person-badge me-1"></i>Tim Peneliti
                    </h6>
                    <table class="table table-sm table-bordered rounded" style="font-size:.83rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th><th>NIDN/NIM</th><th>Peran</th><th>Unit</th>
                            </tr>
                        </thead>
                        <tbody id="d-tim"></tbody>
                    </table>

                    {{-- Ringkasan --}}
                    <h6 class="fw-bold text-muted mb-2 mt-3" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.05em;">
                        <i class="bi bi-card-text me-1"></i>Ringkasan
                    </h6>
                    <div id="d-ringkasan" class="p-3 rounded-3 bg-light small" style="line-height:1.7;max-height:180px;overflow-y:auto;white-space:pre-wrap;">-</div>

                    {{-- Info tambahan --}}
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div class="d-flex gap-2 align-items-center p-2 rounded-3 bg-light">
                                <i class="bi bi-flag text-success"></i>
                                <div>
                                    <div class="text-muted" style="font-size:.7rem;">Luaran</div>
                                    <div class="fw-bold small" id="d-luaran">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex gap-2 align-items-center p-2 rounded-3 bg-light">
                                <i class="bi bi-file-earmark-check text-primary"></i>
                                <div>
                                    <div class="text-muted" style="font-size:.7rem;">Laporan Akhir</div>
                                    <div class="fw-bold small" id="d-laporan">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex gap-2 align-items-center p-2 rounded-3 bg-light">
                                <i class="bi bi-send text-warning"></i>
                                <div>
                                    <div class="text-muted" style="font-size:.7rem;">Tgl Submit</div>
                                    <div class="fw-bold small" id="d-submit">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex gap-2 align-items-center p-2 rounded-3 bg-light">
                                <i class="bi bi-diagram-3 text-info"></i>
                                <div>
                                    <div class="text-muted" style="font-size:.7rem;">Jenis</div>
                                    <div class="fw-bold small" id="d-jenis">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                <a id="btnCetakPdf" href="#" target="_blank" class="btn btn-danger fw-semibold btn-sm px-4" style="border-radius:8px;">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Cetak Proposal
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
const detailRoute = '{{ url("pimpinan/proposal") }}';
const cetakRoute  = '{{ url("pimpinan/proposal") }}';

function formatRp(n) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
}

document.querySelectorAll('.btn-detail').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        const modal = new bootstrap.Modal(document.getElementById('modalDetail'));

        document.getElementById('modalLoading').style.display = '';
        document.getElementById('modalContent').style.display = 'none';
        document.getElementById('modalJudul').textContent = 'Memuat...';
        document.getElementById('modalBadges').innerHTML = '';

        modal.show();

        fetch(`${detailRoute}/${id}/detail`)
            .then(r => r.json())
            .then(d => {
                document.getElementById('modalJudul').textContent = d.judul;

                // Badges
                const bColors = { DISETUJUI:'success', DITOLAK:'danger', DIAJUKAN:'primary', DIREVIEW:'warning', DRAFT:'secondary' };
                const bc = bColors[d.status] || 'secondary';
                document.getElementById('modalBadges').innerHTML =
                    `<span class="badge bg-${bc} px-3 py-2" style="border-radius:20px;font-size:.7rem;">${d.status}</span>
                     <span class="badge bg-light text-dark border px-3 py-2" style="border-radius:20px;font-size:.7rem;">${d.jenis_skema}</span>
                     <code class="small text-muted">${d.kode || ''}</code>`;

                document.getElementById('d-skema').textContent = d.skema;
                document.getElementById('d-tahun').textContent = d.tahun;
                document.getElementById('d-rab').textContent   = formatRp(d.total_rab);
                document.getElementById('d-cair').textContent  = formatRp(d.total_cair);
                document.getElementById('d-luaran').textContent   = d.luaran_count + ' Target';
                document.getElementById('d-laporan').textContent  = d.has_laporan ? '✅ Sudah Upload' : '⏳ Belum Upload';
                document.getElementById('d-submit').textContent   = d.tanggal_submit;
                document.getElementById('d-jenis').textContent    = d.jenis_skema;
                document.getElementById('d-ringkasan').textContent = d.ringkasan;

                // Tim
                let rows = `<tr class="table-light fw-semibold">
                    <td>${d.ketua}</td><td>${d.nidn_ketua}</td><td>Ketua</td><td>${d.unit}</td></tr>`;
                d.anggota_dosen.forEach(a => {
                    rows += `<tr><td>${a.nama}</td><td>${a.nidn}</td><td>${a.peran||'Anggota'}</td><td>-</td></tr>`;
                });
                d.anggota_mhs.forEach(m => {
                    rows += `<tr><td>${m.nama}</td><td>${m.nim}</td><td>Mahasiswa</td><td>-</td></tr>`;
                });
                document.getElementById('d-tim').innerHTML = rows;

                // Link cetak
                document.getElementById('btnCetakPdf').href = `${cetakRoute}/${id}/cetak-pdf`;

                document.getElementById('modalLoading').style.display = 'none';
                document.getElementById('modalContent').style.display = '';
            })
            .catch(() => {
                document.getElementById('modalLoading').innerHTML = '<div class="text-danger">Gagal memuat data.</div>';
            });
    });
});
</script>

@endsection
