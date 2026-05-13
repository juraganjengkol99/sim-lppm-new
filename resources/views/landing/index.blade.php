@extends('landing.layouts.app')

@section('title', ($pengaturan->nama_aplikasi ?? 'SIM LPPM') . ' - Beranda')

@push('styles')
<style>
    .hero-carousel .carousel-item {
        height: 600px;
        background-color: var(--primary);
        color: white;
        position: relative;
    }
    @media (max-width: 768px) {
        .hero-carousel .carousel-item {
            height: 450px;
        }
    }
    .hero-carousel .carousel-item img {
        object-fit: cover;
        height: 100%;
        width: 100%;
        opacity: 0.4;
    }
    .hero-carousel .carousel-caption {
        bottom: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding-bottom: 50px;
    }
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }
        .hero-subtitle {
            font-size: 1rem !important;
        }
    }
    .hero-subtitle {
        font-size: 1.25rem;
        font-weight: 400;
        margin-bottom: 2rem;
        max-width: 800px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2rem;
        text-align: center;
    }
    @media (max-width: 768px) {
        .section-title {
            font-size: 1.6rem;
        }
    }
    .card-news {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        height: 100%;
    }
    .card-news:hover {
        transform: translateY(-5px);
    }
    .card-news img {
        height: 200px;
        object-fit: cover;
    }
    .card-announcement {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        height: 100%;
        transition: box-shadow 0.3s ease;
    }
    .card-announcement:hover {
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    }
    .feature-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        background-color: rgba(var(--primary-rgb, 30, 64, 175), 0.1);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    .bg-shape {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: auto;
        z-index: 1;
    }
</style>
@endpush

@section('content')

<!-- Hero Carousel Section -->
@if($carousels->count() > 0)
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
    <div class="carousel-indicators">
        @foreach($carousels as $index => $carousel)
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($carousels as $index => $carousel)
        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
            <img src="{{ Storage::url($carousel->image_path) }}" alt="{{ $carousel->title }}">
            <div class="carousel-caption">
                <h1 class="hero-title">{{ $carousel->title }}</h1>
                <p class="hero-subtitle">{{ $carousel->subtitle }}</p>
                @if($carousel->button_text && $carousel->button_link)
                    <a href="{{ $carousel->button_link }}" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill text-dark shadow">{{ $carousel->button_text }}</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
@else
<div class="hero-carousel" style="height: 400px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); display: flex; align-items: center; justify-content: center; color: white; text-align: center;">
    <div>
        <h1 class="hero-title">Selamat Datang di {{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}</h1>
        <p class="hero-subtitle">Sistem Informasi Manajemen Penelitian dan Pengabdian kepada Masyarakat</p>
    </div>
</div>
@endif

<!-- Berita Terbaru Section -->
<section id="berita" class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title">Berita Terbaru</h2>
        <p class="text-center text-muted mb-5">Berita terbaru terkait dengan aturan maupun informasi Penelitian dan Pengabdian kepada Masyarakat.</p>
        
        <div class="row g-4">
            @forelse($beritas as $berita)
            <div class="col-md-4">
                <div class="card card-news">
                    @if($berita->thumbnail)
                        <img src="{{ Storage::url($berita->thumbnail) }}" class="card-img-top" alt="{{ $berita->judul }}">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                            <i class="bi bi-image fs-1"></i>
                        </div>
                    @endif
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3"><a href="#" class="text-dark text-decoration-none">{{ $berita->judul }}</a></h5>
                        <p class="card-text text-muted small mb-3">{{ Str::limit(strip_tags($berita->konten), 100) }}</p>
                        <p class="card-text"><small class="text-muted"><i class="bi bi-calendar3"></i> {{ $berita->published_at->format('d M Y') }}</small></p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted">
                <p>Belum ada berita terbaru.</p>
            </div>
            @endforelse
        </div>
        
        @if($beritas->count() > 0)
        <div class="text-center mt-5">
            <a href="#" class="btn btn-outline-primary rounded-pill px-4">Lihat berita lainnya...</a>
        </div>
        @endif
    </div>
</section>

<!-- Pengumuman Section -->
<section id="pengumuman" class="py-5" style="background-color: #f8fafc;">
    <div class="container">
        <h2 class="section-title">Pengumuman Terbaru</h2>
        <p class="text-center text-muted mb-5">Pengumuman Terbaru terkait dengan aturan maupun informasi Penelitian dan Pengabdian kepada Masyarakat.</p>
        
        <div class="row g-4">
            @forelse($pengumumans as $pengumuman)
            <div class="col-md-4">
                <div class="card card-announcement bg-white p-4">
                    <h5 class="fw-bold text-primary mb-3">{{ $pengumuman->nomor ?? 'Pengumuman' }}</h5>
                    <p class="text-dark fw-medium mb-3">{{ $pengumuman->judul }}</p>
                    @if($pengumuman->file_lampiran)
                        <div class="mb-4">
                            <small class="text-muted d-block mb-1">Unduh Dokumen:</small>
                            <a href="{{ Storage::url($pengumuman->file_lampiran) }}" class="text-primary text-decoration-none small" target="_blank">
                                <i class="bi bi-file-earmark-pdf-fill"></i> Lampiran Dokumen
                            </a>
                        </div>
                    @endif
                    <div class="mt-auto pt-3 border-top text-muted small">
                        <i class="bi bi-calendar-event"></i> {{ $pengumuman->published_at->format('D, M d Y') }}
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted">
                <p>Belum ada pengumuman terbaru.</p>
            </div>
            @endforelse
        </div>
        
        @if($pengumumans->count() > 0)
        <div class="text-center mt-5">
            <a href="#" class="btn btn-outline-primary rounded-pill px-4">Lihat pengumuman lainnya...</a>
        </div>
        @endif
    </div>
</section>

<!-- Fitur Section -->
<section id="tentang" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}</h2>
            <p class="text-muted">Fitur yang tersedia untuk membantu Anda membuat dan mengelola usulan Anda.</p>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    @foreach($fiturs->take(ceil($fiturs->count()/2)) as $fitur)
                    <div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="feature-icon-box">
                                <i class="bi {{ $fitur->icon ?? 'bi-star' }}"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">{{ $fitur->title }}</h5>
                                <p class="text-muted small mb-0">{{ $fitur->description }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4 text-center mb-4">
                @if(isset($pengaturan->video_url))
                <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-lg">
                    <iframe src="{{ str_replace('watch?v=', 'embed/', $pengaturan->video_url) }}" title="Video Profil" allowfullscreen></iframe>
                </div>
                @else
                <img src="https://via.placeholder.com/400x300?text=App+Preview" class="img-fluid rounded-4 shadow-lg" alt="App Preview">
                @endif
            </div>
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    @foreach($fiturs->skip(ceil($fiturs->count()/2)) as $fitur)
                    <div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="feature-icon-box">
                                <i class="bi {{ $fitur->icon ?? 'bi-star' }}"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">{{ $fitur->title }}</h5>
                                <p class="text-muted small mb-0">{{ $fitur->description }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
