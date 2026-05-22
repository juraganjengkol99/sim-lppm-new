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
use App\Models\MitraPenelitian;
use App\Models\DanaDiusulkan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProposalTabController extends Controller
{
    private function checkAccess($id_proposal)
    {
        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENELITIAN');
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

        if ($request->filled('nama_kelompok_riset')) {
            \App\Models\KelompokRiset::updateOrCreate(
                ['id_proposal' => $id_proposal],
                [
                    'nama_kelompok' => $request->nama_kelompok_riset,
                    'deskripsi' => $request->deskripsi_kelompok_riset
                ]
            );
        }

        return back()->with('success', 'Substansi berhasil disimpan.')->with('active_tab', 'substansi');
    }

    // --- LUARAN ---
    public function storeLuaran(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);

        $request->validate([
            'id_jenis_luaran' => 'required|exists:mst_jenis_luaran,id_jenis_luaran',
            'target' => 'required|string|max:300',
            'tahun_ke' => 'required|integer|min:1',
            'id_bidang_strategis' => 'nullable|exists:mst_bidang_strategis,id_strategis',
        ]);

        LuaranPenelitian::create([
            'id_proposal' => $id_proposal,
            'id_jenis_luaran' => $request->id_jenis_luaran, 
            'target' => $request->target,
            'tahun_ke' => $request->tahun_ke,
            'keterangan' => $request->keterangan,
            'id_bidang_strategis' => $request->id_bidang_strategis
        ]);

        return back()->with('success', 'Target luaran ditambahkan.')->with('active_tab', 'luaran');
    }

    public function destroyLuaran($id_proposal, $id_luaran)
    {
        $this->checkAccess($id_proposal);
        LuaranPenelitian::where('id_proposal', $id_proposal)->where('id_klp_luaran', $id_luaran)->delete();
        return back()->with('success', 'Target luaran dihapus.')->with('active_tab', 'luaran');
    }

    // --- DANA USULAN ---
    public function storeDana(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);

        $request->validate([
            'tahun_ke' => 'required|integer|min:1',
            'total_dana' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:300'
        ]);

        DanaDiusulkan::create([
            'id_proposal' => $id_proposal,
            'tahun_ke' => $request->tahun_ke,
            'total_dana' => $request->total_dana,
            'keterangan' => $request->keterangan
        ]);

        return back()->with('success', 'Dana usulan ditambahkan.')->with('active_tab', 'rab');
    }

    public function destroyDana($id_proposal, $id_dana)
    {
        $this->checkAccess($id_proposal);
        DanaDiusulkan::where('id_proposal', $id_proposal)->where('id_dana', $id_dana)->delete();
        return back()->with('success', 'Dana usulan dihapus.')->with('active_tab', 'rab');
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

    // --- MITRA KERJASAMA ---
    public function storeMitra(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);

        $request->validate([
            'nama_mitra'          => 'required|string|max:200',
            'institusi'           => 'required|string|max:200',
            'surel'               => 'nullable|email|max:150',
            'alamat_institusi'    => 'nullable|string|max:500',
            'dana_kontribusi'     => 'nullable|numeric|min:0',
            'keterangan'          => 'nullable|string|max:300',
            'surat_kesanggupan'   => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $suratPath = null;
        if ($request->hasFile('surat_kesanggupan')) {
            $file = $request->file('surat_kesanggupan');
            $filename = 'MITRA_'.$id_proposal.'_'.time().'.'.$file->getClientOriginalExtension();
            $suratPath = $file->storeAs('mitra_docs', $filename, 'public');
        }

        MitraPenelitian::create([
            'id_proposal'             => $id_proposal,
            'nama_mitra'              => $request->nama_mitra,
            'institusi'               => $request->institusi,
            'surel'                   => $request->surel,
            'alamat_institusi'        => $request->alamat_institusi,
            'dana_kontribusi'         => $request->dana_kontribusi ?? 0,
            'keterangan'              => $request->keterangan,
            'surat_kesanggupan_path'  => $suratPath,
        ]);

        return back()->with('success', 'Mitra kerjasama berhasil ditambahkan.')->with('active_tab', 'mitra');
    }

    public function destroyMitra($id_proposal, $id_mitra)
    {
        $this->checkAccess($id_proposal);
        MitraPenelitian::where('id_proposal', $id_proposal)->where('id_mitra', $id_mitra)->delete();
        return back()->with('success', 'Mitra kerjasama dihapus.')->with('active_tab', 'mitra');
    }

    // --- BERKAS & FINAL SUBMIT ---
    public function storeBerkas(Request $request, $id_proposal)
    {
        $this->checkAccess($id_proposal);

        $request->validate([
            'file_proposal' => 'required|file|mimes:pdf|max:10240', // max 10MB
            'url_artikel' => 'nullable|url|max:500',
            'file_artikel' => 'nullable|file|mimes:pdf|max:5120', // max 5MB
            'file_lainnya' => 'nullable|file|mimes:pdf,zip,rar|max:10240' // max 10MB
        ]);

        $file = $request->file('file_proposal');
        $filename = 'PROP_'.$id_proposal.'_'.time().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('proposal_docs', $filename, 'public');

        DokumenPendukung::updateOrCreate(
            ['id_proposal' => $id_proposal, 'jenis_dokumen' => 'PROPOSAL_LENGKAP'],
            ['file_path' => $path, 'keterangan' => 'File Utama Proposal']
        );

        if ($request->filled('url_artikel') || $request->hasFile('file_artikel')) {
            $artikelPath = null;
            if ($request->hasFile('file_artikel')) {
                $fileArtikel = $request->file('file_artikel');
                $artikelFilename = 'ARTIKEL_'.$id_proposal.'_'.time().'.'.$fileArtikel->getClientOriginalExtension();
                $artikelPath = $fileArtikel->storeAs('proposal_docs', $artikelFilename, 'public');
            }

            DokumenPendukung::updateOrCreate(
                ['id_proposal' => $id_proposal, 'jenis_dokumen' => 'ARTIKEL'],
                [
                    'url_artikel' => $request->url_artikel,
                    'file_path' => $artikelPath ?? \App\Models\DokumenPendukung::where('id_proposal', $id_proposal)->where('jenis_dokumen', 'ARTIKEL')->value('file_path'),
                    'keterangan' => 'Artikel Pendukung'
                ]
            );
        }

        if ($request->hasFile('file_lainnya')) {
            $fileLainnya = $request->file('file_lainnya');
            $lainnyaFilename = 'OTHER_'.$id_proposal.'_'.time().'.'.$fileLainnya->getClientOriginalExtension();
            $lainnyaPath = $fileLainnya->storeAs('proposal_docs', $lainnyaFilename, 'public');

            DokumenPendukung::updateOrCreate(
                ['id_proposal' => $id_proposal, 'jenis_dokumen' => 'DOKUMEN_LAIN'],
                ['file_path' => $lainnyaPath, 'keterangan' => 'Dokumen Pendukung Lainnya']
            );
        }

        return back()->with('success', 'Berkas berhasil diunggah/diperbarui.')->with('active_tab', 'berkas');
    }

    public function submitFinal(Request $request, $id_proposal)
    {
        $proposal = $this->checkAccess($id_proposal);
        $oldStatus = $proposal->status;

        // Validasi kelengkapan
        // 1. RAB Minimal ada
        if ($proposal->rab()->count() == 0) {
            return back()
                ->with('error', 'Tidak dapat mengajukan proposal. Anda belum mengisi Rincian Anggaran Biaya (RAB).')
                ->with('active_tab', 'rab');
        }

        // 2. Berkas minimal ada
        if ($proposal->dokumen()->where('jenis_dokumen', 'PROPOSAL_LENGKAP')->count() == 0) {
            return back()
                ->with('error', 'Tidak dapat mengajukan proposal. Anda belum mengunggah file utama proposal.')
                ->with('active_tab', 'berkas');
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
            ? 'Proposal hasil revisi berhasil dikirim kembali ke Reviewer!' 
            : 'Proposal Anda berhasil diajukan dan sedang menunggu proses verifikasi!';

        return redirect()->route('dosen.penelitian.usulan.index')->with('success', $msg);
    }
}
