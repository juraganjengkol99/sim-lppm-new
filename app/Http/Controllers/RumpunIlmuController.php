<?php
/**
 * Controller untuk pengelolaan master data Rumpun Ilmu
 * SIM LPPM Universitas Horizon
 */

namespace App\Http\Controllers;

use App\Models\RumpunIlmu;
use Illuminate\Http\Request;

class RumpunIlmuController extends Controller
{
    /**
     * Tampilkan daftar rumpun ilmu dengan pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $query = RumpunIlmu::with('indukRumpun');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_rumpun', 'like', "%{$search}%")
                  ->orWhere('kode_rumpun', 'like', "%{$search}%")
                  ->orWhereHas('indukRumpun', function ($q) use ($search) {
                      $q->where('nama_rumpun', 'like', "%{$search}%");
                  });
        }

        // Urutkan berdasarkan level induk terlebih dahulu, lalu nama
        $rumpunIlmus = $query->orderByRaw('CASE WHEN id_rumpun_induk IS NULL THEN 0 ELSE 1 END')
                             ->orderBy('kode_rumpun')
                             ->paginate(15);

        return view('master.rumpun_ilmu.index', compact('rumpunIlmus'));
    }

    /**
     * Tampilkan form untuk menambah rumpun ilmu baru.
     */
    public function create()
    {
        // Hanya ambil rumpun yang tidak memiliki induk untuk dijadikan calon induk (menjaga kedalaman maks 2 level)
        $indukRumpuns = RumpunIlmu::whereNull('id_rumpun_induk')->orderBy('nama_rumpun')->get();
        return view('master.rumpun_ilmu.create', compact('indukRumpuns'));
    }

    /**
     * Simpan rumpun ilmu baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_rumpun'     => 'required|string|max:20|unique:mst_rumpun_ilmu,kode_rumpun',
            'nama_rumpun'     => 'required|string|max:200',
            'id_rumpun_induk' => 'nullable|exists:mst_rumpun_ilmu,id_rumpun'
        ]);

        RumpunIlmu::create([
            'kode_rumpun'     => $request->kode_rumpun,
            'nama_rumpun'     => $request->nama_rumpun,
            'id_rumpun_induk' => $request->id_rumpun_induk,
        ]);

        return redirect()->route('master.rumpun-ilmu.index')
                         ->with('success', 'Master Rumpun Ilmu berhasil ditambahkan.');
    }

    /**
     * Tampilkan form untuk mengedit rumpun ilmu.
     */
    public function edit(RumpunIlmu $rumpunIlmu)
    {
        // Periksa apakah rumpun ini memiliki sub-rumpun (berperan sebagai induk)
        $hasChildren = RumpunIlmu::where('id_rumpun_induk', $rumpunIlmu->id_rumpun)->exists();

        // Cari calon induk: yang bukan dirinya sendiri, dan bukan sub-rumpun itu sendiri
        $indukRumpuns = RumpunIlmu::whereNull('id_rumpun_induk')
                                  ->where('id_rumpun', '!=', $rumpunIlmu->id_rumpun)
                                  ->orderBy('nama_rumpun')
                                  ->get();

        return view('master.rumpun_ilmu.edit', compact('rumpunIlmu', 'indukRumpuns', 'hasChildren'));
    }

    /**
     * Perbarui data rumpun ilmu.
     */
    public function update(Request $request, RumpunIlmu $rumpunIlmu)
    {
        $request->validate([
            'kode_rumpun'     => 'required|string|max:20|unique:mst_rumpun_ilmu,kode_rumpun,' . $rumpunIlmu->id_rumpun . ',id_rumpun',
            'nama_rumpun'     => 'required|string|max:200',
            'id_rumpun_induk' => 'nullable|exists:mst_rumpun_ilmu,id_rumpun'
        ]);

        // Validasi circular reference
        if ($request->id_rumpun_induk == $rumpunIlmu->id_rumpun) {
            return back()->withInput()->with('error', 'Rumpun Induk tidak boleh sama dengan Rumpun Ilmu itu sendiri.');
        }

        // Jika memiliki anak, tidak boleh ditumpangkan di bawah induk lain
        $hasChildren = RumpunIlmu::where('id_rumpun_induk', $rumpunIlmu->id_rumpun)->exists();
        if ($hasChildren && $request->filled('id_rumpun_induk')) {
            return back()->withInput()->with('error', 'Rumpun Ilmu ini memiliki sub-rumpun aktif, sehingga tidak bisa dijadikan sebagai sub-rumpun dari rumpun lain.');
        }

        $rumpunIlmu->update([
            'kode_rumpun'     => $request->kode_rumpun,
            'nama_rumpun'     => $request->nama_rumpun,
            'id_rumpun_induk' => $request->id_rumpun_induk,
        ]);

        return redirect()->route('master.rumpun-ilmu.index')
                         ->with('success', 'Master Rumpun Ilmu berhasil diperbarui.');
    }

    /**
     * Hapus rumpun ilmu.
     */
    public function destroy(RumpunIlmu $rumpunIlmu)
    {
        // Pastikan tidak memiliki sub-rumpun
        $hasChildren = RumpunIlmu::where('id_rumpun_induk', $rumpunIlmu->id_rumpun)->exists();
        if ($hasChildren) {
            return redirect()->route('master.rumpun-ilmu.index')
                             ->with('error', 'Gagal menghapus! Rumpun Ilmu ini masih memiliki sub-rumpun. Harap hapus atau pindahkan sub-rumpun terlebih dahulu.');
        }

        try {
            $rumpunIlmu->delete();
            return redirect()->route('master.rumpun-ilmu.index')
                             ->with('success', 'Master Rumpun Ilmu berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.rumpun-ilmu.index')
                             ->with('error', 'Gagal menghapus! Rumpun Ilmu ini sedang digunakan oleh data lain (misalnya usulan penelitian/pengabdian).');
        }
    }
}
