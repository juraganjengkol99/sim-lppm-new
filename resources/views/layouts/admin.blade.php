<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — {{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }} {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}</title>
    <meta name="description" content="SIM LPPM {{ $pengaturan->nama_institusi ?? 'Universitas Horizon' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css">

    @if(isset($pengaturan) && $pengaturan->favicon)
        <link rel="shortcut icon" href="{{ asset('storage/' . $pengaturan->favicon) }}" type="image/x-icon">
    @endif

    <style>
        @php
            $primaryHex = $pengaturan->warna_primer ?? '#1e40af';
            $accentHex = $pengaturan->warna_aksen ?? '#f59e0b';
            
            $hexToRgb = function($hex) {
                $hex = str_replace('#', '', $hex);
                if(strlen($hex) == 3) {
                    $r = hexdec(substr($hex,0,1).substr($hex,0,1));
                    $g = hexdec(substr($hex,1,1).substr($hex,1,1));
                    $b = hexdec(substr($hex,2,1).substr($hex,2,1));
                } else {
                    $r = hexdec(substr($hex,0,2));
                    $g = hexdec(substr($hex,2,2));
                    $b = hexdec(substr($hex,4,2));
                }
                return "$r, $g, $b";
            };
            
            $primaryRgb = $hexToRgb($primaryHex);
            $accentRgb = $hexToRgb($accentHex);
        @endphp

        :root {
            --primary: {{ $primaryHex }};
            --primary-rgb: {{ $primaryRgb }};
            --primary-light: {{ $pengaturan->warna_sekunder ?? '#3b82f6' }};
            --accent: {{ $accentHex }};
            --accent-rgb: {{ $accentRgb }};
            --sidebar-bg: {{ $pengaturan->warna_sidebar ?? '#0f172a' }};
            --sidebar-hover: {{ isset($pengaturan->warna_sidebar) ? \Illuminate\Support\Str::of($pengaturan->warna_sidebar)->replace('0', '1')->replace('2', '3') : '#1e293b' }};
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Poppins', sans-serif !important;
        }

        /* Sidebar Dark */
        .app-sidebar {
            background: var(--sidebar-bg) !important;
            border-right: 1px solid rgba(255, 255, 255, .08) !important;
        }

        .sidebar-brand {
            background: var(--primary) !important;
            border-bottom: 1px solid rgba(255, 255, 255, .1) !important;
            opacity: 0.9;
        }

        .brand-text {
            font-weight: 800 !important;
            font-size: 1rem !important;
            color: #fff !important;
            letter-spacing: -.02em;
        }

        .brand-icon-text {
            background: rgba(255, 255, 255, .2);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            font-weight: 800;
            color: #fff;
            margin-right: .5rem;
        }

        .sidebar-menu .nav-link {
            color: #4b5563 !important;
            border-radius: 8px !important;
            margin: 2px 8px !important;
            padding: .55rem .85rem !important;
            transition: all .2s !important;
            font-size: .875rem !important;
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(0, 0, 0, .05) !important;
            color: var(--primary) !important;
        }

        .sidebar-menu .nav-link.active {
            background: var(--primary) !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .nav-icon {
            font-size: 1rem !important;
            margin-right: .5rem !important;
        }

        .nav-header {
            color: #9ca3af !important;
            font-size: .65rem !important;
            font-weight: 700 !important;
            letter-spacing: .1em !important;
            padding: .75rem 1rem .25rem !important;
            text-transform: uppercase;
        }

        /* Topbar */
        .app-header {
            background: #fff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .06) !important;
        }

        /* Content */
        .app-content-header {
            background: transparent !important;
        }

        .app-content-header h3 {
            font-weight: 700 !important;
            font-size: 1.4rem !important;
            color: #1e293b !important;
        }

        /* Override global link and primary colors */
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }
        .btn-primary { 
            background-color: var(--primary) !important; 
            border-color: var(--primary) !important;
        }
        .btn-primary:hover {
            background-color: var(--primary-light) !important;
            border-color: var(--primary-light) !important;
        }

        /* Badge role */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .2rem .65rem;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .role-ADMIN {
            background: #fee2e2;
            color: #dc2626;
        }

        .role-OPERATOR {
            background: #fef3c7;
            color: #d97706;
        }

        .role-DOSEN {
            background: #dbeafe;
            color: var(--primary);
        }

        .role-REVIEWER {
            background: #ede9fe;
            color: #7c3aed;
        }

        .role-PIMPINAN {
            background: #dcfce7;
            color: #16a34a;
        }

        .role-KEUANGAN {
            background: #ffedd5;
            color: #ea580c;
        }

        .role-MAHASISWA {
            background: #f0fdf4;
            color: #15803d;
        }

        /* Footer */
        .app-footer {
            background: #f8fafc !important;
            border-top: 1px solid #e2e8f0 !important;
            font-size: .8rem !important;
            color: #64748b !important;
        }

        /* Premium Filter Controls */
        .filter-search-input {
            padding-left: 35px !important;
            border-radius: 8px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.9rem !important;
            background-color: #f8fafc !important;
            transition: all 0.2s ease-in-out !important;
            height: 38px !important;
        }
        .filter-search-input:focus {
            background-color: #fff !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.15) !important;
            outline: 0;
        }
        .filter-select {
            border-radius: 8px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.9rem !important;
            background-color: #f8fafc !important;
            transition: all 0.2s ease-in-out !important;
            height: 38px !important;
            padding: 0 36px 0 12px !important;
            font-weight: 500 !important;
        }
        .filter-select:focus {
            background-color: #fff !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.15) !important;
            outline: 0;
        }
    </style>
    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        @php
            $notifCount = 0;
            $recentNotifs = collect();
            try {
                if (Auth::check() && \Schema::hasTable('notifikasi')) {
                    $notifCount = \App\Models\Notifikasi::where('id_pengguna', Auth::user()->id_pengguna)
                        ->where('is_read', 0)
                        ->count();
                    $recentNotifs = \App\Models\Notifikasi::where('id_pengguna', Auth::user()->id_pengguna)
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                }
            } catch (\Exception $e) {}
        @endphp

        {{-- ═══ NAVBAR TOP ═══ --}}
        <nav class="app-header navbar navbar-expand navbar-light">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list fs-5"></i>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    {{-- Notifikasi Dropdown --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            @if($notifCount > 0)
                                <span class="position-absolute top-1 start-75 translate-middle badge rounded-pill bg-danger"
                                    style="font-size:.55rem;">
                                    {{ $notifCount > 9 ? '9+' : $notifCount }}
                                </span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow border-0 p-0" style="min-width: 320px; border-radius: 12px; overflow: hidden;">
                            <div class="px-3 py-2 bg-primary text-white d-flex justify-content-between align-items-center">
                                <span class="fw-bold small">Notifikasi</span>
                                @if($notifCount > 0)
                                    <span class="badge bg-white text-primary rounded-pill" style="font-size: .7rem;">{{ $notifCount }} Baru</span>
                                @endif
                            </div>
                            <div class="list-group list-group-flush" style="max-height: 350px; overflow-y: auto;">
                                @forelse($recentNotifs as $notif)
                                    <a href="{{ $notif->url ?? '#' }}" class="list-group-item list-group-item-action p-3 border-0 border-bottom {{ !$notif->is_read ? 'bg-light' : '' }}">
                                        <div class="d-flex gap-3">
                                            <div class="flex-shrink-0">
                                                <div class="rounded-circle bg-{{ !$notif->is_read ? 'primary' : 'secondary' }} d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-info-circle text-white"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <h6 class="mb-0 fw-bold small" style="color: #1e293b;">{{ $notif->judul }}</h6>
                                                    <small class="text-muted" style="font-size: .7rem;">{{ $notif->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-0 text-muted small text-truncate" style="max-width: 200px;">{{ $notif->isi }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-4 text-center text-muted">
                                        <i class="bi bi-bell-slash fs-4 d-block mb-2"></i>
                                        <span class="small">Tidak ada notifikasi</span>
                                    </div>
                                @endforelse
                            </div>
                            <a href="{{ route('notifikasi.index') }}" class="dropdown-item text-center py-2 bg-light border-top small fw-bold text-primary">
                                Lihat Semua Notifikasi
                            </a>
                        </div>
                    </li>

                    {{-- User dropdown --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                            data-bs-toggle="dropdown">
                            @if(Auth::user()->foto)
                                <img src="{{ asset('storage/' . Auth::user()->foto) }}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
                            @else
                                <div
                                    style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#1e40af);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;">
                                    {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif
                            <span class="d-none d-md-block" style="font-size:.875rem;font-weight:600;color:#1e293b;">
                                {{ Str::limit(Auth::user()->nama_lengkap, 20) }}
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width:220px;">
                            <li class="px-3 py-2">
                                <div style="font-weight:700;color:#1e293b;font-size:.9rem;">
                                    {{ Auth::user()->nama_lengkap }}</div>
                                <div style="font-size:.75rem;color:#64748b;">{{ Auth::user()->email }}</div>
                                <div class="mt-1">
                                    <span
                                        class="role-badge role-{{ Auth::user()->role }}">{{ Auth::user()->role }}</span>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="bi bi-person me-2"></i>Profil Saya
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        {{-- ═══ SIDEBAR ═══ --}}
        <aside class="app-sidebar" data-bs-theme="light">
            <div class="sidebar-brand">
                <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center">
                    @if(isset($pengaturan) && $pengaturan->logo_aplikasi)
                        <img src="{{ asset('storage/' . $pengaturan->logo_aplikasi) }}" alt="Logo" class="me-2" style="height: 32px; width: auto; border-radius: 4px;">
                    @else
                        <span class="brand-icon-text">LP</span>
                    @endif
                    <span class="brand-text">{{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }}</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2 pb-3">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">

                        <li class="nav-header">MAIN NAVIGATION</li>
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        {{-- PENELITIAN (Khusus Dosen) --}}
                        @if(Auth::user()->isDosen())
                            <li class="nav-header">Penelitian</li>
                            <li class="nav-item">
                                <a href="{{ route('dosen.penelitian.usulan.index') }}"
                                    class="nav-link {{ request()->routeIs('dosen.penelitian.usulan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-file-earmark-text"></i>
                                    <p>Proposal Penelitian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dosen.pelaksanaan.index') }}"
                                    class="nav-link {{ request()->routeIs('dosen.pelaksanaan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-journal-text"></i>
                                    <p>Pelaksanaan & Pelaporan</p>
                                </a>
                            </li>

                        @endif

                        {{-- PENGABDIAN (Khusus Dosen) --}}
                        @if(Auth::user()->isDosen())
                            <li class="nav-header">Pengabdian Masyarakat.</li>
                            <li class="nav-item">
                                <a href="{{ route('dosen.pengabdian.usulan.index') }}"
                                    class="nav-link {{ request()->routeIs('dosen.pengabdian.usulan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>Proposal Pengabdian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dosen.pengabdian.pelaksanaan.index') }}"
                                    class="nav-link {{ request()->routeIs('dosen.pengabdian.pelaksanaan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-journal-richtext"></i>
                                    <p>Pelaksanaan PkM</p>
                                </a>
                            </li>
                        @endif

                        {{-- DOKUMEN & TEMPLATE (Dosen) --}}
                        @if(Auth::user()->isDosen())
                            <li class="nav-header">Unduh Dokumen</li>
                            <li class="nav-item">
                                <a href="{{ route('dosen.master_dokumen.index') }}"
                                    class="nav-link {{ request()->routeIs('dosen.master_dokumen.index') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-cloud-arrow-down-fill text-info"></i>
                                    <p>Template & Panduan</p>
                                </a>
                            </li>
                        @endif

                        {{-- MASTER DATA (Admin & Operator) --}}
                        @if(Auth::user()->isAdmin() || Auth::user()->isOperator())
                            <li class="nav-header">Master Data</li>
                            <li class="nav-item has-treeview {{ request()->is('master/*') ? 'menu-open' : '' }}">
                                <a href="#" class="nav-link {{ request()->is('master/*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-database-fill"></i>
                                    <p>Master Data <i class="bi bi-chevron-right nav-arrow ms-auto"></i></p>
                                </a>
                                <ul class="nav nav-treeview ps-3"
                                    style="display: {{ request()->is('master/*') ? 'block' : 'none' }};">
                                    <li class="nav-item">
                                        <a href="{{ route('master.unit-kerja.index') }}"
                                            class="nav-link {{ request()->routeIs('master.unit-kerja.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-building"></i>
                                            <p>Unit Kerja</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('master.dosen.index') }}"
                                            class="nav-link {{ request()->routeIs('master.dosen.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-person-badge"></i>
                                            <p>Dosen</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('master.mahasiswa.index') }}"
                                            class="nav-link {{ request()->routeIs('master.mahasiswa.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-mortarboard"></i>
                                            <p>Mahasiswa</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('master.skema.index') }}"
                                            class="nav-link {{ request()->routeIs('master.skema.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-diagram-3"></i>
                                            <p>Skema</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('master.tahun-anggaran.index') }}"
                                            class="nav-link {{ request()->routeIs('master.tahun-anggaran.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-calendar3"></i>
                                            <p>Tahun Anggaran</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('master.bidang-fokus.index') }}"
                                            class="nav-link {{ request()->routeIs('master.bidang-fokus.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-bookmark-check"></i>
                                            <p>Bidang Fokus</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('master.rumpun-ilmu.index') }}"
                                            class="nav-link {{ request()->routeIs('master.rumpun-ilmu.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-diagram-2"></i>
                                            <p>Rumpun Ilmu</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('master.pengguna.index') }}"
                                            class="nav-link {{ request()->routeIs('master.pengguna.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-people-fill"></i>
                                            <p>Pengguna</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('master.master-dokumen.index') }}"
                                            class="nav-link {{ request()->routeIs('master.master-dokumen.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-file-earmark-arrow-up"></i>
                                            <p>Master Dokumen</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        {{-- CMS LANDING PAGE (Admin & Operator) --}}
                        @if(Auth::user()->isAdmin() || Auth::user()->isOperator())
                            <li class="nav-header">CMS Landing Page</li>
                            <li class="nav-item has-treeview {{ request()->is('admin/cms/*') ? 'menu-open' : '' }}">
                                <a href="#" class="nav-link {{ request()->is('admin/cms/*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-layout-text-window-reverse"></i>
                                    <p>CMS & Pengaturan <i class="bi bi-chevron-right nav-arrow ms-auto"></i></p>
                                </a>
                                <ul class="nav nav-treeview ps-3"
                                    style="display: {{ request()->is('admin/cms/*') ? 'block' : 'none' }};">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.cms.berita.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.cms.berita.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-newspaper"></i>
                                            <p>Berita</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.cms.pengumuman.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.cms.pengumuman.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-megaphone"></i>
                                            <p>Pengumuman</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.cms.carousel.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.cms.carousel.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-images"></i>
                                            <p>Carousel Banner</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.cms.fitur.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.cms.fitur.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-star"></i>
                                            <p>Fitur Unggulan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.cms.e-katalog.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.cms.e-katalog.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-journal-album"></i>
                                            <p>E-Katalog</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.cms.pengaturan.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.cms.pengaturan.*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-gear"></i>
                                            <p>Pengaturan CMS</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        {{-- TRANSAKSI ADMIN --}}
                        @if(Auth::user()->isAdmin() || Auth::user()->isOperator())
                            <li class="nav-header">Manajemen Proposal</li>
                            <li class="nav-item">
                                <a href="{{ route('admin.penelitian.proposal.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.penelitian.proposal.index') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-inboxes"></i>
                                    <p>Usulan Masuk <span class="badge bg-danger ms-1"
                                            style="font-size:.65rem;">{{ \App\Models\ProposalPenelitian::where('status', 'DIAJUKAN')->count() }}</span>
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.penelitian.proposal.sla') }}"
                                    class="nav-link {{ request()->routeIs('admin.penelitian.proposal.sla') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-hourglass-split"></i>
                                    <p>Monitoring SLA & Alur</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.laporan.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-flag-fill"></i>
                                    <p>Verifikasi Laporan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.rekapitulasi.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.rekapitulasi.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-table"></i>
                                    <p>Rekapitulasi & Ekspor</p>
                                </a>
                            </li>
                        @endif

                        {{-- KEUANGAN --}}
                         @if(Auth::user()->role === 'KEUANGAN' || Auth::user()->isAdmin())
                             <li class="nav-header">Manajemen Keuangan</li>
                             <li class="nav-item">
                                 <a href="{{ route('keuangan.dashboard') }}"
                                     class="nav-link {{ request()->routeIs('keuangan.dashboard') ? 'active' : '' }}">
                                     <i class="nav-icon bi bi-cash-stack"></i>
                                     <p>Pencairan Dana Hibah</p>
                                 </a>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route('keuangan.laporan') }}" class="nav-link {{ request()->routeIs('keuangan.laporan') ? 'active' : '' }}">
                                     <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
                                     <p>Laporan Keuangan</p>
                                 </a>
                             </li>
                         @endif

                        {{-- PIMPINAN --}}
                        @if(Auth::user()->role === 'PIMPINAN' || Auth::user()->isAdmin())
                            <li class="nav-header">Menu Eksekutif</li>
                            <li class="nav-item">
                                <a href="{{ route('pimpinan.dashboard') }}"
                                    class="nav-link {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-speedometer2"></i>
                                    <p>Executive Dashboard</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pimpinan.laporan') }}"
                                    class="nav-link {{ request()->routeIs('pimpinan.laporan') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-journal-check"></i>
                                    <p>Monitoring Usulan</p>
                                </a>
                            </li>
                        @endif

                        {{-- MENU REVIEWER (Dinamis — hanya muncul jika Dosen ini punya penugasan) --}}
                        @if(Auth::user()->isDosen() && \App\Models\ReviewerPenugasan::where('id_reviewer', Auth::user()->id_dosen)->exists())
                            <li class="nav-header">Menu Reviewer</li>
                            <li class="nav-item">
                                <a href="{{ route('reviewer.penelitian.penugasan.index') }}"
                                    class="nav-link text-warning fw-bold {{ request()->routeIs('reviewer.penelitian.penugasan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-star-half"></i>
                                    <p>Penugasan Review <span class="badge bg-warning text-dark ms-1"
                                            style="font-size:.65rem;">{{ \App\Models\ReviewerPenugasan::where('id_reviewer', Auth::user()->id_dosen)->count() }}</span>
                                    </p>
                                </a>
                            </li>
                        @endif

                        @if($notifCount > 0)
                            <li class="nav-header">Notifikasi</li>
                            <li class="nav-item">
                                <a href="{{ route('notifikasi.index') }}"
                                    class="nav-link text-danger {{ request()->routeIs('notifikasi.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-bell-fill"></i>
                                    <p>Notifikasi <span class="badge bg-danger ms-1">{{ $notifCount }}</span></p>
                                </a>
                            </li>
                        @endif

                        @if(Auth::user()->isAdmin())
                            <li class="nav-header">Konfigurasi</li>
                            <li class="nav-item">
                                <a href="{{ route('admin.pengaturan.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-gear-fill"></i>
                                    <p>Pengaturan Aplikasi</p>
                                </a>
                            </li>
                        @endif

                    </ul>
                </nav>
            </div>
        </aside>

        {{-- ═══ MAIN CONTENT ═══ --}}
        <main class="app-main">
            <div class="app-content-header py-3">
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h3 class="mb-0">@yield('title', 'Dashboard')</h3>
                            <nav aria-label="breadcrumb" class="mt-1">
                                <ol class="breadcrumb mb-0" style="font-size:.8rem;">
                                    @hasSection('breadcrumb')
                                        @yield('breadcrumb')
                                    @else
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    @endif
                                </ol>
                            </nav>
                        </div>
                        @yield('header-action')
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </main>

        {{-- ═══ FOOTER ═══ --}}
        <footer class="app-footer">
            <div class="d-flex justify-content-between align-items-center px-3 py-2">
                @if(isset($pengaturan))
                    <div>{!! $pengaturan->footer_text !!}</div>
                @else
                    <strong>&copy; {{ date('Y') }} <a href="#" class="text-decoration-none text-primary">Universitas
                            Horizon</a> &mdash; LPPM</strong>
                @endif
                <span class="d-none d-sm-inline">{{ $pengaturan->nama_aplikasi ?? 'SIM LPPM' }} v{{ $pengaturan->versi_aplikasi ?? '1.0' }} &bull; SQL Server</span>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js"></script>
    @stack('scripts')
</body>

</html>