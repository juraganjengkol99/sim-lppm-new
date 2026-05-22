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

    public function eKatalog(Request $request)
    {
        $query = \App\Models\MasterDokumenLppm::with(['fakultas', 'prodi'])->where('is_publik', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul_dokumen', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('fakultas')) {
            $query->where('id_fakultas', $request->fakultas);
        }

        if ($request->filled('prodi')) {
            $query->where('id_prodi', $request->prodi);
        }

        $dokumens = $query->orderBy('tahun', 'desc')->orderBy('kategori', 'asc')->get();

        $fakultas = \App\Models\UnitKerja::where('jenis_unit', 'FAKULTAS')
            ->where('is_aktif', true)
            ->orderBy('nama_unit', 'asc')
            ->get();

        $prodi = \App\Models\UnitKerja::where('jenis_unit', 'PRODI')
            ->where('is_aktif', true)
            ->orderBy('nama_unit', 'asc')
            ->get();

        return view('landing.e-katalog', compact('dokumens', 'fakultas', 'prodi'));
    }
}
