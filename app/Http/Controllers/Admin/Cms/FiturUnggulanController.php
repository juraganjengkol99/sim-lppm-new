<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FiturUnggulanController extends Controller
{
    public function index()
    {
        $fiturs = \App\Models\FiturUnggulan::orderBy('urutan', 'asc')->get();
        return view('admin.cms.fitur.index', compact('fiturs'));
    }

    public function create()
    {
        return view('admin.cms.fitur.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'urutan' => 'nullable|integer',
        ]);

        \App\Models\FiturUnggulan::create([
            'title' => $request->title,
            'icon' => $request->icon,
            'description' => $request->description,
            'urutan' => $request->urutan ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.cms.fitur.index')->with('success', 'Fitur berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $fitur = \App\Models\FiturUnggulan::findOrFail($id);
        return view('admin.cms.fitur.edit', compact('fitur'));
    }

    public function update(Request $request, string $id)
    {
        $fitur = \App\Models\FiturUnggulan::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:200',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'urutan' => 'nullable|integer',
        ]);

        $fitur->update([
            'title' => $request->title,
            'icon' => $request->icon,
            'description' => $request->description,
            'urutan' => $request->urutan ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.cms.fitur.index')->with('success', 'Fitur berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $fitur = \App\Models\FiturUnggulan::findOrFail($id);
        $fitur->delete();
        return redirect()->route('admin.cms.fitur.index')->with('success', 'Fitur berhasil dihapus');
    }
}
