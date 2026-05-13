@extends('layouts.admin')

@section('title', 'Carousel Banner')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Carousel Banner</li>
@endsection

@section('header-action')
    <a href="{{ route('admin.cms.carousel.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Banner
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
                                    <th class="px-4 py-3" width="5%">Urutan</th>
                                    <th class="px-4 py-3" width="20%">Gambar</th>
                                    <th class="px-4 py-3" width="30%">Teks</th>
                                    <th class="px-4 py-3" width="15%">Status</th>
                                    <th class="px-4 py-3" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($carousels as $carousel)
                                <tr>
                                    <td class="px-4 py-3 text-center">{{ $carousel->urutan }}</td>
                                    <td class="px-4 py-3">
                                        <img src="{{ Storage::url($carousel->image_path) }}" alt="Banner" class="img-thumbnail" style="height: 60px; object-fit: cover; width: 100px;">
                                    </td>
                                    <td class="px-4 py-3">
                                        <strong>{{ $carousel->title ?: '(Tanpa Judul)' }}</strong><br>
                                        <small class="text-muted">{{ Str::limit($carousel->subtitle, 40) }}</small>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($carousel->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.cms.carousel.edit', $carousel->id) }}" class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.cms.carousel.destroy', $carousel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus banner ini?');">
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
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data carousel.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
