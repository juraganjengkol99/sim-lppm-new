<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Mahasiswa::with('unitKerja');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
        }

        $mahasiswas = $query->orderBy('nama_lengkap')->paginate(10);
        
        return view('master.mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Hanya ambil unit kerja berjenis PRODI atau FAKULTAS untuk mahasiswa
        $unitKerjas = UnitKerja::where('is_aktif', true)
                               ->whereIn('jenis_unit', ['PRODI', 'FAKULTAS'])
                               ->orderBy('nama_unit')
                               ->get();
        return view('master.mahasiswa.create', compact('unitKerjas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim'          => 'required|string|max:20|unique:mst_mahasiswa,nim',
            'nama_lengkap' => 'required|string|max:200',
            'id_unit'      => 'required|exists:mst_unit_kerja,id_unit',
            'jenis_kelamin' => 'required|in:L,P',
            'tahun_angkatan'  => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'email'        => 'nullable|email|max:150',
            'no_hp'        => 'nullable|string|max:20',
            'is_aktif'     => 'boolean'
        ]);

        $data = $request->all();
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;

        Mahasiswa::create($data);

        return redirect()->route('master.mahasiswa.index')
                         ->with('success', 'Data Mahasiswa berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        $unitKerjas = UnitKerja::where('is_aktif', true)
                               ->whereIn('jenis_unit', ['PRODI', 'FAKULTAS'])
                               ->orderBy('nama_unit')
                               ->get();
        return view('master.mahasiswa.edit', compact('mahasiswa', 'unitKerjas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim'          => 'required|string|max:20|unique:mst_mahasiswa,nim,' . $mahasiswa->id_mahasiswa . ',id_mahasiswa',
            'nama_lengkap' => 'required|string|max:200',
            'id_unit'      => 'required|exists:mst_unit_kerja,id_unit',
            'jenis_kelamin' => 'required|in:L,P',
            'tahun_angkatan'  => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'email'        => 'nullable|email|max:150',
            'no_hp'        => 'nullable|string|max:20',
            'is_aktif'     => 'boolean'
        ]);

        $data = $request->all();
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;
        
        $mahasiswa->update($data);

        return redirect()->route('master.mahasiswa.index')
                         ->with('success', 'Data Mahasiswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        try {
            $mahasiswa->delete();
            return redirect()->route('master.mahasiswa.index')
                             ->with('success', 'Data Mahasiswa berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.mahasiswa.index')
                             ->with('error', 'Gagal menghapus! Data Mahasiswa ini mungkin terhubung dengan tim peneliti proposal.');
        }
    }
}
