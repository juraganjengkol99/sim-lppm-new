<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = \App\Models\Berita::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.cms.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.cms.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $slug = \Illuminate\Support\Str::slug($request->judul) . '-' . time();
        $path = null;
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('berita', 'public');
        }

        \App\Models\Berita::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'konten' => $request->konten,
            'thumbnail' => $path,
            'is_publish' => $request->has('is_publish'),
            'published_at' => $request->has('is_publish') ? now() : null,
            'created_by' => \Auth::user()->id_pengguna,
        ]);

        return redirect()->route('admin.cms.berita.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $berita = \App\Models\Berita::findOrFail($id);
        return view('admin.cms.berita.edit', compact('berita'));
    }

    public function update(Request $request, string $id)
    {
        $berita = \App\Models\Berita::findOrFail($id);
        
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'judul' => $request->judul,
            'konten' => $request->konten,
            'is_publish' => $request->has('is_publish'),
        ];

        // Update slug if title changed
        if ($request->judul !== $berita->judul) {
            $data['slug'] = \Illuminate\Support\Str::slug($request->judul) . '-' . time();
        }

        // Handle publish time
        if ($request->has('is_publish') && !$berita->is_publish) {
            $data['published_at'] = now();
        } elseif (!$request->has('is_publish')) {
            $data['published_at'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($berita->thumbnail && \Storage::exists('public/' . $berita->thumbnail)) {
                \Storage::delete('public/' . $berita->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('admin.cms.berita.index')->with('success', 'Berita berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $berita = \App\Models\Berita::findOrFail($id);
        if ($berita->thumbnail && \Storage::exists('public/' . $berita->thumbnail)) {
            \Storage::delete('public/' . $berita->thumbnail);
        }
        $berita->delete();
        return redirect()->route('admin.cms.berita.index')->with('success', 'Berita berhasil dihapus');
    }
}
