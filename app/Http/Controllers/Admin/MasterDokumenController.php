<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterDokumenController extends Controller
{
    public function index()
    {
        $dokumens = MasterDokumen::orderBy('created_at', 'desc')->get();
        return view('admin.master_dokumen.index', compact('dokumens'));
    }

    public function create()
    {
        return view('admin.master_dokumen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'kategori' => 'required|in:TEMPLATE,PANDUAN,SK,LAINNYA',
            'file_dokumen' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120', // Max 5MB
            'keterangan' => 'nullable|string',
        ]);

        $filePath = $request->file('file_dokumen')->store('master_dokumen', 'public');

        MasterDokumen::create([
            'nama_dokumen' => $request->nama_dokumen,
            'kategori' => $request->kategori,
            'file_path' => $filePath,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('master.master-dokumen.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit($id)
    {
        $dokumen = MasterDokumen::findOrFail($id);
        return view('admin.master_dokumen.edit', compact('dokumen'));
    }

    public function update(Request $request, $id)
    {
        $dokumen = MasterDokumen::findOrFail($id);

        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'kategori' => 'required|in:TEMPLATE,PANDUAN,SK,LAINNYA',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
            'keterangan' => 'nullable|string',
        ]);

        $data = [
            'nama_dokumen' => $request->nama_dokumen,
            'kategori' => $request->kategori,
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('file_dokumen')) {
            // Delete old file
            if ($dokumen->file_path) {
                Storage::disk('public')->delete($dokumen->file_path);
            }
            $data['file_path'] = $request->file('file_dokumen')->store('master_dokumen', 'public');
        }

        $dokumen->update($data);

        return redirect()->route('master.master-dokumen.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dokumen = MasterDokumen::findOrFail($id);
        if ($dokumen->file_path) {
            Storage::disk('public')->delete($dokumen->file_path);
        }
        $dokumen->delete();

        return redirect()->route('master.master-dokumen.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}
