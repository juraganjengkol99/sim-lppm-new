<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanAkhir;
use App\Models\ProposalPenelitian;

class LaporanAdminController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = LaporanAkhir::with(['proposal.skema', 'proposal.ketua', 'buktiPengeluaran', 'luaranWajib']);

        // Search Filter
        if ($request->search) {
            $query->whereHas('proposal', function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_proposal', 'like', '%' . $request->search . '%')
                  ->orWhereHas('ketua', function($q2) use ($request) {
                      $q2->where('nama_lengkap', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // Status Filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $laporan = $query->orderBy('tanggal_submit', 'desc')->paginate(15);

        return view('admin.laporan.index', compact('laporan'));
    }

    public function verifikasi($id_lapakhir)
    {
        $laporan = LaporanAkhir::findOrFail($id_lapakhir);

        if ($laporan->status !== 'SUBMITTED') {
            return back()->with('error', 'Laporan belum disubmit oleh dosen atau sudah diverifikasi sebelumnya.');
        }

        $laporan->status = 'VERIFIED';
        $laporan->save();

        // Ubah status proposal menjadi SELESAI
        $proposal = $laporan->proposal;
        if ($proposal) {
            $proposal->status = 'SELESAI';
            $proposal->save();
        }

        // Kirim notifikasi ke dosen
        try {
            \App\Models\Notifikasi::create([
                'id_pengguna' => $proposal->ketua->pengguna->id_pengguna ?? null,
                'judul' => '✅ Laporan Akhir Diverifikasi',
                'isi'   => 'Laporan Akhir untuk proposal "' . $proposal->judul . '" telah diverifikasi oleh Admin. Selamat, hibah Anda dinyatakan SELESAI!',
                'is_read' => false,
            ]);
        } catch (\Exception $e) {}

        return back()->with('success', 'Laporan berhasil diverifikasi. Status proposal diubah menjadi SELESAI.');
    }
}
