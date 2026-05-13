<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi BIMA - LPPM')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary: {{ $pengaturan->warna_primer ?? '#1e40af' }};
            --primary-dark: {{ $pengaturan->warna_primer ?? '#1e3a8a' }};
            --accent: {{ $pengaturan->warna_aksen ?? '#f59e0b' }};
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            @if(isset($pengaturan->bg_landing_page))
            background-image: url('{{ Storage::url($pengaturan->bg_landing_page) }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            @endif
        }
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            backdrop-filter: blur(10px);
        }
        .navbar-brand img {
            height: 40px;
        }
        .nav-link {
            font-weight: 500;
            color: #1e293b !important;
            padding: 0.5rem 1rem !important;
        }
        .nav-link:hover {
            color: var(--primary) !important;
        }
        .btn-login {
            background-color: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 8px;
            font-weight: 600;
            padding: 0.4rem 1.5rem;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: var(--primary);
            color: white;
        }
        .footer {
            background-color: white;
            padding: 4rem 0 2rem;
            margin-top: 5rem;
            border-top: 1px solid #e2e8f0;
        }
        .footer-title {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 1.5rem;
        }
        .footer-link {
            color: #64748b;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
        }
        .footer-link:hover {
            color: var(--primary);
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('landing') }}">
                @if(isset($pengaturan) && $pengaturan->logo_aplikasi)
                    <img src="{{ Storage::url($pengaturan->logo_aplikasi) }}" alt="Logo">
                @else
                    <i class="bi bi-mortarboard-fill text-primary fs-3"></i>
                @endif
                <span class="fw-bold" style="color: var(--primary);">{{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}#berita">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}#pengumuman">Pengumuman</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing.e-katalog') }}">E-Katalog</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-login">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="padding-top: 76px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if(isset($pengaturan) && $pengaturan->logo_aplikasi)
                            <img src="{{ Storage::url($pengaturan->logo_aplikasi) }}" alt="Logo" height="50">
                        @else
                            <i class="bi bi-mortarboard-fill text-primary fs-1"></i>
                        @endif
                        <h4 class="fw-bold text-primary mb-0">{{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}</h4>
                    </div>
                    <p class="text-muted">Basis Informasi Penelitian dan Pengabdian kepada Masyarakat.</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="#" class="btn btn-sm btn-primary rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-info text-white rounded-circle"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="btn btn-sm btn-danger rounded-circle"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5 class="footer-title">Menu</h5>
                    <a href="{{ route('landing') }}" class="footer-link">Beranda</a>
                    <a href="{{ route('landing') }}#berita" class="footer-link">Berita</a>
                    <a href="{{ route('landing') }}#pengumuman" class="footer-link">Pengumuman</a>
                    <a href="{{ route('landing.e-katalog') }}" class="footer-link">E-Katalog</a>
                </div>
                <div class="col-lg-3 col-md-4 mb-4">
                    <h5 class="footer-title">Tautan</h5>
                    <a href="#" class="footer-link">PDDIKTI</a>
                    <a href="#" class="footer-link">SINTA</a>
                    <a href="#" class="footer-link">ARJUNA</a>
                    <a href="#" class="footer-link">GARUDA</a>
                </div>
                <div class="col-lg-3 col-md-4 mb-4">
                    <h5 class="footer-title">Kontak Kami</h5>
                    <p class="text-muted"><i class="bi bi-geo-alt-fill text-primary me-2"></i> {{ $pengaturan->alamat ?? 'Jl. Raya Rengasbandung, Karawang, Jawa Barat.' }}</p>
                    <p class="text-muted"><i class="bi bi-envelope-fill text-primary me-2"></i> {{ $pengaturan->email_kontak ?? 'lppm@horizon.ac.id' }}</p>
                    <p class="text-muted"><i class="bi bi-telephone-fill text-primary me-2"></i> {{ $pengaturan->no_telp ?? '-' }}</p>
                </div>
            </div>
            <div class="border-top pt-3 mt-3 text-center">
                <small class="text-muted">&copy; {{ date('Y') }} {{ $pengaturan->nama_institusi ?? 'Institusi' }}. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
