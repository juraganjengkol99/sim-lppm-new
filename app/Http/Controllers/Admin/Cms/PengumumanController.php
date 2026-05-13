<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = \App\Models\Pengumuman::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.cms.pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        return view('admin.cms.pengumuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'nullable|string|max:100',
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'file_lampiran' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip,rar|max:5120',
        ]);

        $slug = \Illuminate\Support\Str::slug($request->judul) . '-' . time();
        $path = null;
        if ($request->hasFile('file_lampiran')) {
            $path = $request->file('file_lampiran')->store('pengumuman', 'public');
        }

        \App\Models\Pengumuman::create([
            'nomor' => $request->nomor,
            'judul' => $request->judul,
            'slug' => $slug,
            'konten' => $request->konten,
            'file_lampiran' => $path,
            'is_publish' => $request->has('is_publish'),
            'published_at' => $request->has('is_publish') ? now() : null,
            'created_by' => \Auth::user()->id_pengguna,
        ]);

        return redirect()->route('admin.cms.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $pengumuman = \App\Models\Pengumuman::findOrFail($id);
        return view('admin.cms.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, string $id)
    {
        $pengumuman = \App\Models\Pengumuman::findOrFail($id);
        
        $request->validate([
            'nomor' => 'nullable|string|max:100',
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'file_lampiran' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip,rar|max:5120',
        ]);

        $data = [
            'nomor' => $request->nomor,
            'judul' => $request->judul,
            'konten' => $request->konten,
            'is_publish' => $request->has('is_publish'),
        ];

        // Update slug if title changed
        if ($request->judul !== $pengumuman->judul) {
            $data['slug'] = \Illuminate\Support\Str::slug($request->judul) . '-' . time();
        }

        // Handle publish time
        if ($request->has('is_publish') && !$pengumuman->is_publish) {
            $data['published_at'] = now();
        } elseif (!$request->has('is_publish')) {
            $data['published_at'] = null;
        }

        if ($request->hasFile('file_lampiran')) {
            if ($pengumuman->file_lampiran && \Storage::exists('public/' . $pengumuman->file_lampiran)) {
                \Storage::delete('public/' . $pengumuman->file_lampiran);
            }
            $data['file_lampiran'] = $request->file('file_lampiran')->store('pengumuman', 'public');
        }

        $pengumuman->update($data);

        return redirect()->route('admin.cms.pengumuman.index')->with('success', 'Pengumuman berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $pengumuman = \App\Models\Pengumuman::findOrFail($id);
        if ($pengumuman->file_lampiran && \Storage::exists('public/' . $pengumuman->file_lampiran)) {
            \Storage::delete('public/' . $pengumuman->file_lampiran);
        }
        $pengumuman->delete();
        return redirect()->route('admin.cms.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus');
    }
}
