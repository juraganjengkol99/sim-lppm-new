<?php
/**
 * Controller untuk pengelolaan master data Bidang Fokus
 * SIM LPPM Universitas Horizon
 */

namespace App\Http\Controllers;

use App\Models\BidangFokus;
use Illuminate\Http\Request;

class BidangFokusController extends Controller
{
    /**
     * Tampilkan daftar bidang fokus dengan pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $query = BidangFokus::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_bidang', 'like', "%{$search}%")
                  ->orWhere('kode_bidang', 'like', "%{$search}%");
        }

        $bidangFokusList = $query->orderBy('kode_bidang')->paginate(10);

        return view('master.bidang_fokus.index', compact('bidangFokusList'));
    }

    /**
     * Tampilkan form untuk menambah bidang fokus baru.
     */
    public function create()
    {
        return view('master.bidang_fokus.create');
    }

    /**
     * Simpan bidang fokus baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_bidang' => 'required|string|max:20|unique:mst_bidang_fokus,kode_bidang',
            'nama_bidang' => 'required|string|max:200',
            'deskripsi'   => 'nullable|string',
            'is_aktif'    => 'boolean'
        ]);

        BidangFokus::create([
            'kode_bidang' => $request->kode_bidang,
            'nama_bidang' => $request->nama_bidang,
            'deskripsi'   => $request->deskripsi,
            'is_aktif'    => $request->has('is_aktif') ? true : false,
        ]);

        return redirect()->route('master.bidang-fokus.index')
                         ->with('success', 'Master Bidang Fokus berhasil ditambahkan.');
    }

    /**
     * Tampilkan form untuk mengedit bidang fokus.
     */
    public function edit(BidangFokus $bidangFokus)
    {
        return view('master.bidang_fokus.edit', compact('bidangFokus'));
    }

    /**
     * Perbarui data bidang fokus.
     */
    public function update(Request $request, BidangFokus $bidangFokus)
    {
        $request->validate([
            'kode_bidang' => 'required|string|max:20|unique:mst_bidang_fokus,kode_bidang,' . $bidangFokus->id_bidang . ',id_bidang',
            'nama_bidang' => 'required|string|max:200',
            'deskripsi'   => 'nullable|string',
            'is_aktif'    => 'boolean'
        ]);

        $bidangFokus->update([
            'kode_bidang' => $request->kode_bidang,
            'nama_bidang' => $request->nama_bidang,
            'deskripsi'   => $request->deskripsi,
            'is_aktif'    => $request->has('is_aktif') ? true : false,
        ]);

        return redirect()->route('master.bidang-fokus.index')
                         ->with('success', 'Master Bidang Fokus berhasil diperbarui.');
    }

    /**
     * Hapus data bidang fokus.
     */
    public function destroy(BidangFokus $bidangFokus)
    {
        try {
            $bidangFokus->delete();
            return redirect()->route('master.bidang-fokus.index')
                             ->with('success', 'Master Bidang Fokus berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('master.bidang-fokus.index')
                             ->with('error', 'Gagal menghapus! Bidang Fokus ini sedang digunakan oleh data lain (misalnya usulan penelitian/pengabdian).');
        }
    }
}
