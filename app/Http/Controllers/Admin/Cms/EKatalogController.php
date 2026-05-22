<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\MasterDokumenLppm;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class EKatalogController extends Controller
{
    public function index()
    {
        $dokumens = MasterDokumenLppm::with(['fakultas', 'prodi'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.cms.e_katalog.index', compact('dokumens'));
    }

    public function create()
    {
        $fakultas = UnitKerja::where('jenis_unit', 'FAKULTAS')
            ->where('is_aktif', true)
            ->orderBy('nama_unit', 'asc')
            ->get();

        $prodi = UnitKerja::where('jenis_unit', 'PRODI')
            ->where('is_aktif', true)
            ->orderBy('nama_unit', 'asc')
            ->get();

        return view('admin.cms.e_katalog.create', compact('fakultas', 'prodi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_dokumen' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer|min:1900|max:2100',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:5120', // Max 5MB
            'url_eksternal' => 'nullable|url|max:500',
            'deskripsi' => 'nullable|string',
            'id_fakultas' => 'nullable|exists:mst_unit_kerja,id_unit',
            'id_prodi' => 'nullable|exists:mst_unit_kerja,id_unit',
        ]);

        $path = null;
        if ($request->hasFile('file_dokumen')) {
            $path = $request->file('file_dokumen')->store('e_katalog', 'public');
        }

        MasterDokumenLppm::create([
            'judul_dokumen' => $request->judul_dokumen,
            'kategori' => $request->kategori,
            'tahun' => $request->tahun,
            'file_path' => $path,
            'url_eksternal' => $request->url_eksternal,
            'deskripsi' => $request->deskripsi,
            'id_pengguna' => Auth::user()->id_pengguna,
            'is_publik' => $request->has('is_publik'),
            'id_fakultas' => $request->id_fakultas,
            'id_prodi' => $request->id_prodi,
        ]);

        return redirect()->route('admin.cms.e-katalog.index')->with('success', 'Dokumen E-Katalog berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $dokumen = MasterDokumenLppm::findOrFail($id);

        $fakultas = UnitKerja::where('jenis_unit', 'FAKULTAS')
            ->where('is_aktif', true)
            ->orderBy('nama_unit', 'asc')
            ->get();

        $prodi = UnitKerja::where('jenis_unit', 'PRODI')
            ->where('is_aktif', true)
            ->orderBy('nama_unit', 'asc')
            ->get();

        return view('admin.cms.e_katalog.edit', compact('dokumen', 'fakultas', 'prodi'));
    }

    public function update(Request $request, $id)
    {
        $dokumen = MasterDokumenLppm::findOrFail($id);

        $request->validate([
            'judul_dokumen' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer|min:1900|max:2100',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:5120',
            'url_eksternal' => 'nullable|url|max:500',
            'deskripsi' => 'nullable|string',
            'id_fakultas' => 'nullable|exists:mst_unit_kerja,id_unit',
            'id_prodi' => 'nullable|exists:mst_unit_kerja,id_unit',
        ]);

        $data = [
            'judul_dokumen' => $request->judul_dokumen,
            'kategori' => $request->kategori,
            'tahun' => $request->tahun,
            'url_eksternal' => $request->url_eksternal,
            'deskripsi' => $request->deskripsi,
            'is_publik' => $request->has('is_publik'),
            'id_fakultas' => $request->id_fakultas,
            'id_prodi' => $request->id_prodi,
        ];

        if ($request->hasFile('file_dokumen')) {
            if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
                Storage::disk('public')->delete($dokumen->file_path);
            }
            $data['file_path'] = $request->file('file_dokumen')->store('e_katalog', 'public');
        }

        $dokumen->update($data);

        return redirect()->route('admin.cms.e-katalog.index')->with('success', 'Dokumen E-Katalog berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dokumen = MasterDokumenLppm::findOrFail($id);

        if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return redirect()->route('admin.cms.e-katalog.index')->with('success', 'Dokumen E-Katalog berhasil dihapus.');
    }
}
