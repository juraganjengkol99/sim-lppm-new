@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Manajemen Pengumuman</h1>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="{{ route('admin.cms.pengumuman.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah Pengumuman
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3" width="5%">No</th>
                                    <th class="px-4 py-3" width="15%">Nomor</th>
                                    <th class="px-4 py-3" width="35%">Judul</th>
                                    <th class="px-4 py-3" width="10%">File</th>
                                    <th class="px-4 py-3" width="10%">Status</th>
                                    <th class="px-4 py-3" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pengumumans as $index => $p)
                                <tr>
                                    <td class="px-4 py-3 text-center">{{ $pengumumans->firstItem() + $index }}</td>
                                    <td class="px-4 py-3">{{ $p->nomor ?? '-' }}</td>
                                    <td class="px-4 py-3"><strong>{{ $p->judul }}</strong></td>
                                    <td class="px-4 py-3 text-center">
                                        @if($p->file_lampiran)
                                            <a href="{{ Storage::url($p->file_lampiran) }}" target="_blank" class="text-danger fs-5">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($p->is_publish)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.cms.pengumuman.edit', $p->id) }}" class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.cms.pengumuman.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data pengumuman.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix bg-white">
                    {{ $pengumumans->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
