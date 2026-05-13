@extends('layouts.admin')

@section('title', 'Fitur Unggulan')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Fitur Unggulan</h1>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="{{ route('admin.cms.fitur.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah Fitur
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
                                    <th class="px-4 py-3" width="5%">Urutan</th>
                                    <th class="px-4 py-3" width="10%">Icon</th>
                                    <th class="px-4 py-3" width="25%">Judul</th>
                                    <th class="px-4 py-3" width="35%">Deskripsi</th>
                                    <th class="px-4 py-3" width="10%">Status</th>
                                    <th class="px-4 py-3" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fiturs as $f)
                                <tr>
                                    <td class="px-4 py-3 text-center">{{ $f->urutan }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <i class="bi {{ $f->icon ?? 'bi-star' }} fs-4 text-primary"></i>
                                    </td>
                                    <td class="px-4 py-3"><strong>{{ $f->title }}</strong></td>
                                    <td class="px-4 py-3 small text-muted">{{ Str::limit($f->description, 60) }}</td>
                                    <td class="px-4 py-3">
                                        @if($f->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.cms.fitur.edit', $f->id) }}" class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.cms.fitur.destroy', $f->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus fitur ini?');">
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
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data fitur.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
