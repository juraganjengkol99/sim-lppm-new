<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReviewerPenugasan;
use App\Models\ReviewerFormPenilaian;
use App\Models\ProposalPenelitian;
use Illuminate\Support\Facades\Auth;

class PenugasanController extends Controller
{
    public function index()
    {
        // Pastikan login sebagai Dosen
        if (!Auth::user()->isDosen()) {
            abort(403, 'Akses khusus Dosen/Reviewer.');
        }

        $penugasans = ReviewerPenugasan::with(['proposal.ketua', 'proposal.skema'])
            ->where('id_reviewer', Auth::user()->id_dosen)
            ->orderBy('tanggal_tugas', 'desc')
            ->paginate(15);

        return view('reviewer.penelitian.penugasan.index', compact('penugasans'));
    }

    public function edit($id_penugasan)
    {
        $penugasan = ReviewerPenugasan::with([
            'proposal.ketua', 
            'proposal.skema', 
            'proposal.dokumen',
            'proposal.rab',
            'proposal.anggotaDosen.dosen',
            'proposal.anggotaNonDosen',
            'proposal.substansi',
            'proposal.luaran',
            'proposal.tahunAnggaran',
            'proposal.mitra',
            'proposal.bidangFokus',
            'proposal.rumpunIlmu',
            'proposal.kelompokRiset',
            'proposal.danaDiusulkan'
        ])->findOrFail($id_penugasan);

        // Keamanan: Hanya reviewer yang ditugaskan yang boleh menilai
        if ($penugasan->id_reviewer != Auth::user()->id_dosen) {
            abort(403, 'Anda tidak ditugaskan untuk mereview proposal ini.');
        }

        // Ambil form penilaian jika sudah ada
        $penilaian = ReviewerFormPenilaian::where('id_penugasan', $id_penugasan)->first();

        return view('reviewer.penelitian.penugasan.edit', compact('penugasan', 'penilaian'));
    }

    public function store(Request $request, $id_penugasan)
    {
        $penugasan = ReviewerPenugasan::findOrFail($id_penugasan);
        $proposal = ProposalPenelitian::findOrFail($penugasan->id_proposal);

        // Validasi
        $request->validate([
            'kebaruan_kontribusi_ilmiah' => 'required|integer|min:0|max:10',
            'kesesuaian_roadmap_prodi' => 'required|integer|min:0|max:10',
            'rumusan_masalah_tujuan' => 'required|integer|min:0|max:10',
            'tinjauan_pustaka_state_of_art' => 'required|integer|min:0|max:10',
            'metode_penelitian' => 'required|integer|min:0|max:10',
            'kelayakan' => 'required|integer|min:0|max:10',
            'luaran_penelitian' => 'required|integer|min:0|max:10',
            'rab' => 'required|integer|min:0|max:10',
            'dampak_penelitian' => 'required|integer|min:0|max:10',
            'rekomendasi' => 'required|in:DISETUJUI,REVISI,DITOLAK',
            'note_reviewer' => 'required|string|max:1000'
        ]);

        $totalSkor = $request->kebaruan_kontribusi_ilmiah +
                     $request->kesesuaian_roadmap_prodi +
                     $request->rumusan_masalah_tujuan +
                     $request->tinjauan_pustaka_state_of_art +
                     $request->metode_penelitian +
                     $request->kelayakan +
                     $request->luaran_penelitian +
                     $request->rab +
                     $request->dampak_penelitian;

        // Simpan / Update Penilaian
        ReviewerFormPenilaian::updateOrCreate(
            ['id_penugasan' => $id_penugasan],
            [
                'kebaruan_kontribusi_ilmiah' => $request->kebaruan_kontribusi_ilmiah,
                'kesesuaian_roadmap_prodi' => $request->kesesuaian_roadmap_prodi,
                'rumusan_masalah_tujuan' => $request->rumusan_masalah_tujuan,
                'tinjauan_pustaka_state_of_art' => $request->tinjauan_pustaka_state_of_art,
                'metode_penelitian' => $request->metode_penelitian,
                'kelayakan' => $request->kelayakan,
                'luaran_penelitian' => $request->luaran_penelitian,
                'rab' => $request->rab,
                'dampak_penelitian' => $request->dampak_penelitian,
                'rekomendasi' => $request->rekomendasi,
                'note_reviewer' => $request->note_reviewer,
                'total_skor' => $totalSkor,
                'tanggal_review' => now()
            ]
        );

        // Update status Penugasan
        $penugasan->status = 'SELESAI';
        $penugasan->save();

        // Catatan: Status Proposal TIDAK diubah otomatis menjadi DISETUJUI/DITOLAK di sini.
        // Penentuan (Penetapan) status akhir dilakukan oleh Operator melalui menu Admin.

        return redirect()->route('reviewer.penelitian.penugasan.index')->with('success', 'Borang Penilaian berhasil disimpan. Menunggu penetapan dari Operator.');
    }
}
