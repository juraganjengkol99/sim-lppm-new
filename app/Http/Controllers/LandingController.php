<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $carousels = \App\Models\LandingCarousel::where('is_active', true)->orderBy('urutan', 'asc')->get();
        $beritas = \App\Models\Berita::where('is_publish', true)->orderBy('published_at', 'desc')->take(3)->get();
        $pengumumans = \App\Models\Pengumuman::where('is_publish', true)->orderBy('published_at', 'desc')->take(3)->get();
        $fiturs = \App\Models\FiturUnggulan::where('is_active', true)->orderBy('urutan', 'asc')->get();
        
        return view('landing.index', compact('carousels', 'beritas', 'pengumumans', 'fiturs'));
    }

    public function eKatalog()
    {
        $dokumens = \App\Models\MasterDokumenLppm::where('is_publik', true)->orderBy('tahun', 'desc')->orderBy('kategori', 'asc')->get();
        return view('landing.e-katalog', compact('dokumens'));
    }
}
