<?php

namespace App\Http\Controllers;

use App\Models\TahunAnggaran;
use Illuminate\Http\Request;

class TahunAnggaranController extends Controller
{
    public function index()
    {
        $tahuns = TahunAnggaran::orderBy('tahun', 'desc')->paginate(10);
        return view('master.tahun_anggaran.index', compact('tahuns'));
    }

    public function create()
    {
        return view('master.tahun_anggaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun'      => 'required|string|regex:/^\d{4}\/\d{4}$/|unique:mst_tahun_anggaran,tahun',
            'keterangan' => 'nullable|string',
            'is_aktif'   => 'boolean'
        ]);

        $data = $request->all();
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;

        TahunAnggaran::create($data);

        return redirect()->route('master.tahun-anggaran.index')
                         ->with('success', 'Tahun Anggaran berhasil ditambahkan.');
    }

    public function edit(TahunAnggaran $tahunAnggaran)
    {
        return view('master.tahun_anggaran.edit', compact('tahunAnggaran'));
    }

    public function update(Request $request, TahunAnggaran $tahunAnggaran)
    {
        $request->validate([
            'tahun'      => 'required|string|regex:/^\d{4}\/\d{4}$/|unique:mst_tahun_anggaran,tahun,' . $tahunAnggaran->id_tahun . ',id_tahun',
            'keterangan' => 'nullable|string',
            'is_aktif'   => 'boolean'
        ]);

        $data = $request->all();
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;

        $tahunAnggaran->update($data);

        return redirect()->route('master.tahun-anggaran.index')
                         ->with('success', 'Tahun Anggaran berhasil diperbarui.');
    }

    public function destroy(TahunAnggaran $tahunAnggaran)
    {
        try {
            $tahunAnggaran->delete();
            return redirect()->route('master.tahun-anggaran.index')
                             ->with('success', 'Tahun Anggaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.tahun-anggaran.index')
                             ->with('error', 'Gagal menghapus! Tahun Anggaran ini mungkin terpakai di sistem.');
        }
    }
}
