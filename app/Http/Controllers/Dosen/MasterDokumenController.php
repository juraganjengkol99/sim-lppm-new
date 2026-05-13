<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\MasterDokumen;
use Illuminate\Http\Request;

class MasterDokumenController extends Controller
{
    public function index()
    {
        $dokumens = MasterDokumen::orderBy('kategori', 'asc')->orderBy('nama_dokumen', 'asc')->get();
        return view('dosen.master_dokumen.index', compact('dokumens'));
    }
}
