@extends('layouts.admin')

@section('title', 'Manajemen Berita')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Manajemen Berita</li>
@endsection

@section('header-action')
    <a href="{{ route('admin.cms.berita.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Berita
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3" width="5%">No</th>
                                    <th class="px-4 py-3" width="15%">Thumbnail</th>
                                    <th class="px-4 py-3" width="35%">Judul</th>
                                    <th class="px-4 py-3" width="15%">Status</th>
                                    <th class="px-4 py-3" width="15%">Tanggal</th>
                                    <th class="px-4 py-3" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($beritas as $index => $berita)
                                <tr>
                                    <td class="px-4 py-3 text-center">{{ $beritas->firstItem() + $index }}</td>
                                    <td class="px-4 py-3">
                                        @if($berita->thumbnail)
                                            <img src="{{ Storage::url($berita->thumbnail) }}" alt="Thumb" class="img-thumbnail" style="height: 50px; object-fit: cover; width: 80px;">
                                        @else
                                            <span class="text-muted small">No Image</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <strong>{{ $berita->judul }}</strong>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($berita->is_publish)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-muted small">
                                        {{ $berita->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.cms.berita.edit', $berita->id) }}" class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.cms.berita.destroy', $berita->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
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
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data berita.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix bg-white">
                    {{ $beritas->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
