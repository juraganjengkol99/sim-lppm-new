@extends('layouts.admin')

@section('title', 'Pengaturan Landing Page')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pengaturan Landing Page</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title text-white mb-0">Atur Background & Media</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.cms.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label">Background Landing Page</label>
                            @if($pengaturan && $pengaturan->bg_landing_page)
                                <div class="mb-3">
                                    <img src="{{ Storage::url($pengaturan->bg_landing_page) }}" alt="Background" class="img-thumbnail" style="max-height: 200px">
                                </div>
                            @endif
                            <input type="file" name="bg_landing_page" class="form-control @error('bg_landing_page') is-invalid @enderror" accept="image/*">
                            <small class="text-muted">Format: JPG/PNG/WEBP. Max: 3MB. Disarankan ukuran 1920x1080px.</small>
                            @error('bg_landing_page') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">URL Video Profil (YouTube)</label>
                            <input type="url" name="video_url" class="form-control @error('video_url') is-invalid @enderror" value="{{ old('video_url', $pengaturan->video_url ?? '') }}" placeholder="Contoh: https://www.youtube.com/watch?v=...">
                            <small class="text-muted">Digunakan untuk fitur video presentasi di halaman beranda.</small>
                            @error('video_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Pengaturan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
