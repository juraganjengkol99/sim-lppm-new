<?php

namespace App\Http\Controllers;

use App\Models\Skema;
use Illuminate\Http\Request;

class SkemaController extends Controller
{
    public function index(Request $request)
    {
        $query = Skema::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_skema', 'like', "%{$search}%")
                  ->orWhere('kode_skema', 'like', "%{$search}%");
        }

        $skemas = $query->orderBy('jenis_skema')->orderBy('nama_skema')->paginate(10);
        
        return view('master.skema.index', compact('skemas'));
    }

    public function create()
    {
        return view('master.skema.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_skema'  => 'required|string|max:50|unique:mst_skema,kode_skema',
            'nama_skema'  => 'required|string|max:200',
            'jenis_skema' => 'required|in:PENELITIAN,PENGABDIAN',
            'deskripsi'   => 'nullable|string',
            'is_aktif'    => 'boolean'
        ]);

        $data = $request->all();
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;

        Skema::create($data);

        return redirect()->route('master.skema.index')
                         ->with('success', 'Skema berhasil ditambahkan.');
    }

    public function edit(Skema $skema)
    {
        return view('master.skema.edit', compact('skema'));
    }

    public function update(Request $request, Skema $skema)
    {
        $request->validate([
            'kode_skema'  => 'required|string|max:50|unique:mst_skema,kode_skema,' . $skema->id_skema . ',id_skema',
            'nama_skema'  => 'required|string|max:200',
            'jenis_skema' => 'required|in:PENELITIAN,PENGABDIAN',
            'deskripsi'   => 'nullable|string',
            'is_aktif'    => 'boolean'
        ]);

        $data = $request->all();
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;

        $skema->update($data);

        return redirect()->route('master.skema.index')
                         ->with('success', 'Skema berhasil diperbarui.');
    }

    public function destroy(Skema $skema)
    {
        try {
            $skema->delete();
            return redirect()->route('master.skema.index')
                             ->with('success', 'Skema berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.skema.index')
                             ->with('error', 'Gagal menghapus! Skema ini mungkin sudah terpakai di Proposal.');
        }
    }
}
