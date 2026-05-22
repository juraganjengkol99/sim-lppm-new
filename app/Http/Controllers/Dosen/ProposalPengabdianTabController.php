<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProposalPenelitian;
use App\Models\AnggotaDosen;
use App\Models\AnggotaNonDosen;
use App\Models\SubstansiPenelitian;
use App\Models\LuaranPenelitian;
use App\Models\RabPenelitian;
use App\Models\DokumenPendukung;
use Illuminate\Support\Facades\Auth;

class ProposalPengabdianTabController extends Controller
{
    private function checkAccess($id_proposal)
    {
        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENGABDIAN');
        })->findOrFail($id_proposal);
        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Unauthorized');
        }
        if ($proposal->status != 'DRAFT' && $proposal->status != 'DIKEMBALIKAN') {
            abort(403, 'Proposal tidak dapat diubah lagi.');
        }
        return $proposal;
    }

    // --- ANGGOTA DOSEN ---
    public function storeAnggotaDosen(Request $request, $id_proposal)
    {
        $proposal = $this->checkAccess($id_proposal);
        
        $request->validate([
            'id_dosen' => 'required|exists:mst_dosen,id_dosen',
            'peran' => 'required|string|max:10',
            'tugas' => 'nullable|string'
        ]);

        if ($request->id_dosen == $proposal->id_ketua) {
            return back()->with('error', 'Dosen tersebut sudah bertindak sebagai Ketua.');
        }

        // Cek duplikasi
        if (AnggotaDosen::where('id_proposal', $id_proposal)->where('id_dosen', $request->id_dosen)->exists()) {
            return back()->with('error', 'Dosen ini sudah ditambahkan sebagai anggota.');
        }

        AnggotaDosen::create([
            'id_proposal' => $id_proposal,
            'id_dosen' => $request->id_dosen,
            'peran' => $request->peran,
            'tugas' => $request->tugas,
            'urutan' => AnggotaDosen::where('id_proposal', $id_proposal)->count() + 2 // 1 is ketua
        ]);

        return back()->with('success', 'Anggota dosen berhasil ditambahkan.')->with('active_tab', 'anggota');
    }

    public function destroyAnggotaDosen($id_proposal, $id_anggota)
    {
        $this->checkAccess($id_proposal);
        AnggotaDosen::where('id_proposal', $id_proposal)->where('id_anggota', $id_anggota)->delete();
        return back()->with('success', 'Anggota dosen dihapus.')->with('active_tab', 'anggota');
    }

    // --- ANGGOTA MAHASISWA ---
    public function storeAnggotaMahasiswa(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);

        $request->validate([
            'id_mahasiswa' => 'required|exists:mst_mahasiswa,id_mahasiswa',
            'peran' => 'nullable|string|max:100',
            'tugas' => 'nullable|string'
        ]);

        if (AnggotaNonDosen::where('id_proposal', $id_proposal)->where('id_mahasiswa', $request->id_mahasiswa)->exists()) {
            return back()->with('error', 'Mahasiswa ini sudah ditambahkan.');
        }

        // Ambil data mahasiswa untuk denormalisasi
        $mhs = \App\Models\Mahasiswa::find($request->id_mahasiswa);

        AnggotaNonDosen::create([
            'id_proposal' => $id_proposal,
            'jenis' => 'MAHASISWA',
            'id_mahasiswa' => $request->id_mahasiswa,
            'nama_lengkap' => $mhs->nama_lengkap,
            'nim_nik' => $mhs->nim,
            'id_unit' => $mhs->id_unit,
            'email' => $mhs->email,
            'no_hp' => $mhs->no_hp,
            'peran' => $request->peran ?: 'Anggota',
            'tugas' => $request->tugas,
            'urutan' => AnggotaNonDosen::where('id_proposal', $id_proposal)->count() + 1
        ]);

        return back()->with('success', 'Anggota mahasiswa berhasil ditambahkan.')->with('active_tab', 'anggota');
    }

    public function destroyAnggotaMahasiswa($id_proposal, $id_anggota)
    {
        $this->checkAccess($id_proposal);
        AnggotaNonDosen::where('id_proposal', $id_proposal)->where('id_anggota', $id_anggota)->delete();
        return back()->with('success', 'Anggota mahasiswa dihapus.')->with('active_tab', 'anggota');
    }

    // --- SUBSTANSI ---
    public function updateSubstansi(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);
        
        SubstansiPenelitian::updateOrCreate(
            ['id_proposal' => $id_proposal],
            $request->only(['rumusan_masalah', 'uraian_kegiatan', 'tujuan_penelitian', 'tinjauan_pustaka', 'state_of_art', 'metode_penelitian', 'kelayakan', 'dampak_penelitian'])
        );

        return back()->with('success', 'Substansi berhasil disimpan.')->with('active_tab', 'substansi');
    }

    // --- LUARAN ---
    public function storeLuaran(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);

        $request->validate([
            'target' => 'required|string|max:300',
            'tahun_ke' => 'required|integer|min:1'
        ]);

        // Default id_jenis_luaran = 1 jika tidak ada referensi (harus disesuaikan nanti jika ada master)
        LuaranPenelitian::create([
            'id_proposal' => $id_proposal,
            'id_jenis_luaran' => 1, 
            'target' => $request->target,
            'tahun_ke' => $request->tahun_ke,
            'keterangan' => $request->keterangan
        ]);

        return back()->with('success', 'Target luaran ditambahkan.')->with('active_tab', 'luaran');
    }

    public function destroyLuaran($id_proposal, $id_luaran)
    {
        $this->checkAccess($id_proposal);
        LuaranPenelitian::where('id_proposal', $id_proposal)->where('id_klp_luaran', $id_luaran)->delete();
        return back()->with('success', 'Luaran dihapus.')->with('active_tab', 'luaran');
    }

    // --- RAB ---
    public function storeRab(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);

        $request->validate([
            'kelompok' => 'required|string|max:100',
            'komponen' => 'required|string|max:200',
            'item' => 'required|string|max:300',
            'satuan' => 'required|string|max:50',
            'harga_satuan' => 'required|numeric|min:0',
            'volume' => 'required|numeric|min:0.1'
        ]);

        $total = $request->harga_satuan * $request->volume;

        RabPenelitian::create([
            'id_proposal' => $id_proposal,
            'tahun_ke' => $request->tahun_ke ?? 1,
            'kelompok' => $request->kelompok,
            'komponen' => $request->komponen,
            'item' => $request->item,
            'satuan' => $request->satuan,
            'harga_satuan' => $request->harga_satuan,
            'volume' => $request->volume,
            'total' => $total,
            'keterangan' => $request->keterangan
        ]);

        return back()->with('success', 'Item RAB ditambahkan.')->with('active_tab', 'rab');
    }

    public function destroyRab($id_proposal, $id_rab)
    {
        $this->checkAccess($id_proposal);
        RabPenelitian::where('id_proposal', $id_proposal)->where('id_rab', $id_rab)->delete();
        return back()->with('success', 'Item RAB dihapus.')->with('active_tab', 'rab');
    }

    // --- BERKAS & FINAL SUBMIT ---
    public function storeBerkas(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);

        $request->validate([
            'file_proposal' => 'required|file|mimes:pdf|max:10240' // max 10MB
        ]);

        $file = $request->file('file_proposal');
        $filename = 'PROP_'.$id_proposal.'_'.time().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('proposal_docs', $filename, 'public');

        DokumenPendukung::updateOrCreate(
            ['id_proposal' => $id_proposal, 'jenis_dokumen' => 'PROPOSAL_LENGKAP'],
            ['file_path' => $path, 'keterangan' => 'File Utama Proposal']
        );

        return back()->with('success', 'Berkas berhasil diunggah.')->with('active_tab', 'berkas');
    }

    public function submitFinal(Request $request, $id_proposal)
    {
        $proposal = $this->checkAccess($id_proposal);
        $oldStatus = $proposal->status;

        // Validasi kelengkapan
        // 1. RAB Minimal ada
        if ($proposal->rab()->count() == 0) {
            return back()->with('error', 'Tidak dapat mengajukan proposal. Anda belum mengisi Rincian Anggaran Biaya (RAB).')->with('active_tab', 'rab');
        }

        // 2. Berkas minimal ada
        if ($proposal->dokumen()->where('jenis_dokumen', 'PROPOSAL_LENGKAP')->count() == 0) {
            return back()->with('error', 'Tidak dapat mengajukan proposal. Anda belum mengunggah file utama proposal.')->with('active_tab', 'berkas');
        }

        // Jika revisi, kembalikan status reviewer agar bisa menilai lagi
        if ($oldStatus == 'DIKEMBALIKAN') {
            $proposal->status = 'DIREVIEW';
            
            // Reset status penugasan reviewer
            \App\Models\ReviewerPenugasan::where('id_proposal', $id_proposal)
                ->update(['status' => 'BELUM']);
        } else {
            $proposal->status = 'DIAJUKAN';
        }

        $proposal->tanggal_submit = now();
        $proposal->save();

        $msg = $oldStatus == 'DIKEMBALIKAN' 
            ? 'Proposal PkM hasil revisi berhasil dikirim kembali ke Reviewer!' 
            : 'Proposal PkM Anda berhasil diajukan dan sedang menunggu proses verifikasi!';

        return redirect()->route('dosen.pengabdian.usulan.index')->with('success', $msg);
    }
}
