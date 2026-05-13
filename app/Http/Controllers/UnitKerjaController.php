<?php

namespace App\Http\Controllers;

use App\Models\UnitKerja;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = UnitKerja::with('induk');

        // Fitur pencarian sederhana
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_unit', 'like', "%{$search}%")
                  ->orWhere('kode_unit', 'like', "%{$search}%");
        }

        $units = $query->orderBy('jenis_unit')->orderBy('nama_unit')->paginate(10);
        
        return view('master.unit_kerja.index', compact('units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $indukUnits = UnitKerja::where('is_aktif', true)->orderBy('nama_unit')->get();
        return view('master.unit_kerja.create', compact('indukUnits'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_unit'  => 'required|string|max:20|unique:mst_unit_kerja,kode_unit',
            'nama_unit'  => 'required|string|max:200',
            'jenis_unit' => 'required|string|in:UNIVERSITAS,FAKULTAS,PRODI,LEMBAGA,UNIT',
            'id_unit_induk' => 'nullable|exists:mst_unit_kerja,id_unit',
            'is_aktif'   => 'boolean'
        ]);

        UnitKerja::create([
            'kode_unit'  => $request->kode_unit,
            'nama_unit'  => $request->nama_unit,
            'jenis_unit' => $request->jenis_unit,
            'id_unit_induk' => $request->id_unit_induk,
            'is_aktif'   => $request->has('is_aktif') ? true : false,
        ]);

        return redirect()->route('master.unit-kerja.index')
                         ->with('success', 'Data Unit Kerja berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UnitKerja $unitKerja)
    {
        $indukUnits = UnitKerja::where('is_aktif', true)
                               ->where('id_unit', '!=', $unitKerja->id_unit) // cegah self reference
                               ->orderBy('nama_unit')->get();
        return view('master.unit_kerja.edit', compact('unitKerja', 'indukUnits'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UnitKerja $unitKerja)
    {
        $request->validate([
            'kode_unit'  => 'required|string|max:20|unique:mst_unit_kerja,kode_unit,' . $unitKerja->id_unit . ',id_unit',
            'nama_unit'  => 'required|string|max:200',
            'jenis_unit' => 'required|string|in:UNIVERSITAS,FAKULTAS,PRODI,LEMBAGA,UNIT',
            'id_unit_induk' => 'nullable|exists:mst_unit_kerja,id_unit',
            'is_aktif'   => 'boolean'
        ]);

        // Cegah cycle referensi (anak dijadikan induk dari induknya dsb - bisa divalidasi lebih kompleks, ini basic)
        if ($request->id_unit_induk == $unitKerja->id_unit) {
            return back()->withInput()->with('error', 'Unit Kerja Induk tidak boleh sama dengan Unit Kerja itu sendiri.');
        }

        $unitKerja->update([
            'kode_unit'  => $request->kode_unit,
            'nama_unit'  => $request->nama_unit,
            'jenis_unit' => $request->jenis_unit,
            'id_unit_induk' => $request->id_unit_induk,
            'is_aktif'   => $request->has('is_aktif') ? true : false,
        ]);

        return redirect()->route('master.unit-kerja.index')
                         ->with('success', 'Data Unit Kerja berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UnitKerja $unitKerja)
    {
        try {
            $unitKerja->delete();
            return redirect()->route('master.unit-kerja.index')
                             ->with('success', 'Data Unit Kerja berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.unit-kerja.index')
                             ->with('error', 'Gagal menghapus! Unit Kerja ini mungkin sedang digunakan oleh data lain (misal: Dosen/Mahasiswa).');
        }
    }
}
