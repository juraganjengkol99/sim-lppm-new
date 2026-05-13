<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Dosen::with('unitKerja');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nidn', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
        }

        $dosens = $query->orderBy('nama_lengkap')->paginate(10);
        
        return view('master.dosen.index', compact('dosens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $unitKerjas = UnitKerja::where('is_aktif', true)->orderBy('nama_unit')->get();
        return view('master.dosen.create', compact('unitKerjas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nidn'          => 'required|string|max:20|unique:mst_dosen,nidn',
            'nip'           => 'nullable|string|max:30',
            'nama_lengkap'  => 'required|string|max:200',
            'gelar_depan'   => 'nullable|string|max:50',
            'gelar_belakang'=> 'nullable|string|max:50',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'email'         => 'required|email|max:150|unique:mst_dosen,email',
            'no_hp'         => 'nullable|string|max:20',
            'id_unit'       => 'required|exists:mst_unit_kerja,id_unit',
            'jabatan_fungsional' => 'nullable|string|max:100',
            'pangkat_golongan'   => 'nullable|string|max:50',
            'pendidikan_terakhir'=> 'nullable|in:S1,S2,S3',
            'sinta_id'      => 'nullable|string|max:50',
            'sinta_score_3yr'     => 'nullable|numeric|min:0',
            'sinta_score_overall' => 'nullable|numeric|min:0',
            'h_index'       => 'nullable|integer|min:0',
            'google_scholar_id' => 'nullable|string|max:100',
            'scopus_id'     => 'nullable|string|max:100',
            'is_aktif'      => 'boolean'
        ]);

        Dosen::create($request->all() + ['is_aktif' => $request->has('is_aktif') ? true : false]);

        return redirect()->route('master.dosen.index')
                         ->with('success', 'Data Dosen berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        $unitKerjas = UnitKerja::where('is_aktif', true)->orderBy('nama_unit')->get();
        return view('master.dosen.edit', compact('dosen', 'unitKerjas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $request->validate([
            'nidn'          => 'required|string|max:20|unique:mst_dosen,nidn,' . $dosen->id_dosen . ',id_dosen',
            'nip'           => 'nullable|string|max:30',
            'nama_lengkap'  => 'required|string|max:200',
            'gelar_depan'   => 'nullable|string|max:50',
            'gelar_belakang'=> 'nullable|string|max:50',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'email'         => 'required|email|max:150|unique:mst_dosen,email,' . $dosen->id_dosen . ',id_dosen',
            'no_hp'         => 'nullable|string|max:20',
            'id_unit'       => 'required|exists:mst_unit_kerja,id_unit',
            'jabatan_fungsional' => 'nullable|string|max:100',
            'pangkat_golongan'   => 'nullable|string|max:50',
            'pendidikan_terakhir'=> 'nullable|in:S1,S2,S3',
            'sinta_id'      => 'nullable|string|max:50',
            'sinta_score_3yr'     => 'nullable|numeric|min:0',
            'sinta_score_overall' => 'nullable|numeric|min:0',
            'h_index'       => 'nullable|integer|min:0',
            'google_scholar_id' => 'nullable|string|max:100',
            'scopus_id'     => 'nullable|string|max:100',
            'is_aktif'      => 'boolean'
        ]);

        $data = $request->all();
        $data['is_aktif'] = $request->has('is_aktif') ? true : false;
        
        $dosen->update($data);

        return redirect()->route('master.dosen.index')
                         ->with('success', 'Data Dosen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        try {
            $dosen->delete();
            return redirect()->route('master.dosen.index')
                             ->with('success', 'Data Dosen berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.dosen.index')
                             ->with('error', 'Gagal menghapus! Data Dosen ini mungkin sedang terhubung dengan Proposal Penelitian.');
        }
    }
}
