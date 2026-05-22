<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProposalPenelitian;
use App\Models\CatatanHarian;
use App\Models\CatatanHarianBerkas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PelaksanaanController extends Controller
{
    // ==========================================
    // PENELITIAN
    // ==========================================

    public function index()
    {
        $id_dosen = Auth::user()->id_dosen;
        // Tampilkan proposal milik Dosen (sebagai ketua atau anggota) yang statusnya DISETUJUI
        $proposals = ProposalPenelitian::with(['skema', 'tahunAnggaran'])
            ->where(function ($q) use ($id_dosen) {
                $q->where('id_ketua', $id_dosen)
                  ->orWhereHas('anggotaDosen', function ($q2) use ($id_dosen) {
                      $q2->where('id_dosen', $id_dosen);
                  });
            })
            ->where('status', 'DISETUJUI')
            ->whereHas('skema', function ($q) {
                $q->where('jenis_skema', 'PENELITIAN');
            })
            ->orderBy('tahun_usulan', 'desc')
            ->paginate(15);

        return view('dosen.penelitian.pelaksanaan.index', compact('proposals'));
    }

    public function logbook($id_proposal)
    {
        $proposal = ProposalPenelitian::with(['skema'])
            ->whereHas('skema', function ($q) {
                $q->where('jenis_skema', 'PENELITIAN');
            })->findOrFail($id_proposal);

        // Pastikan milik dosen yang login (sebagai ketua atau anggota)
        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        $logbooks = CatatanHarian::with('berkas')
            ->where('id_proposal', $id_proposal)
            ->orderBy('tanggal_kegiatan', 'desc')
            ->get();

        return view('dosen.penelitian.pelaksanaan.logbook', compact('proposal', 'logbooks'));
    }

    public function storeLogbook(Request $request, $id_proposal)
    {
        $request->validate([
            'tanggal_kegiatan' => 'required|date',
            'uraian_kegiatan' => 'required|string',
            'persentase_kemajuan' => 'required|numeric|min:0|max:100',
            'file_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120' // 5MB max
        ]);

        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENELITIAN');
        })->findOrFail($id_proposal);
        
        // Verifikasi kepemilikan (sebagai ketua atau anggota)
        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        $catatan = CatatanHarian::create([
            'id_proposal' => $id_proposal,
            'id_pengguna' => Auth::user()->id_pengguna,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'uraian_kegiatan' => $request->uraian_kegiatan,
            'persentase_kemajuan' => $request->persentase_kemajuan,
            'total_berkas_upload' => $request->hasFile('file_bukti') ? 1 : 0
        ]);

        // Jika ada file bukti, simpan ke storage
        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('logbook_bukti/' . $id_proposal, $fileName, 'public');

            CatatanHarianBerkas::insert([
                'id_catatan' => $catatan->id_catatan,
                'nama_berkas' => $fileName,
                'file_path' => $path,
                'ukuran_file' => $file->getSize(),
                'created_at' => now()
            ]);
        }

        return back()->with('success', 'Catatan Harian berhasil ditambahkan.');
    }

    public function destroyLogbook($id_proposal, $id_catatan)
    {
        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENELITIAN');
        })->findOrFail($id_proposal);

        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        $catatan = CatatanHarian::where('id_proposal', $id_proposal)->findOrFail($id_catatan);
        
        // Hapus file fisiknya jika ada
        foreach ($catatan->berkas as $berkas) {
            if (Storage::disk('public')->exists($berkas->file_path)) {
                Storage::disk('public')->delete($berkas->file_path);
            }
        }
        CatatanHarianBerkas::where('id_catatan', $id_catatan)->delete();
        
        $catatan->delete();

        return back()->with('success', 'Catatan Harian beserta file buktinya berhasil dihapus.');
    }

    public function laporanAkhir($id_proposal)
    {
        $proposal = ProposalPenelitian::with(['skema', 'rab'])
            ->whereHas('skema', function ($q) {
                $q->where('jenis_skema', 'PENELITIAN');
            })->findOrFail($id_proposal);

        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        // Ambil data laporan akhir jika sudah ada
        $laporan = \App\Models\LaporanAkhir::with(['buktiPengeluaran', 'luaranWajib'])
            ->where('id_proposal', $id_proposal)
            ->first();

        return view('dosen.penelitian.pelaksanaan.laporan_akhir', compact('proposal', 'laporan'));
    }

    public function storeLaporanAkhir(Request $request, $id_proposal)
    {
        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENELITIAN');
        })->findOrFail($id_proposal);
        
        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        // Validasi Dokumen Utama
        $request->validate([
            'ringkasan' => 'required|string',
            'keyword' => 'required|string',
            'persentase_dana_terserap' => 'required|numeric|min:0|max:100',
            'file_substansi' => 'nullable|file|mimes:pdf|max:10240', // 10MB
            'file_poster' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'url_video_profile' => 'nullable|url',
            
            // Validasi Bukti Pengeluaran
            'deskripsi_kuitansi' => 'required|string',
            'jumlah_kuitansi' => 'required|numeric|min:1',
            'file_kuitansi' => 'nullable|file|mimes:pdf,jpg,png|max:2048',

            // Validasi Luaran
            'judul_artikel' => 'required|string',
            'nama_jurnal' => 'required|string',
            'eissn' => 'required|string',
            'lembaga_indeks' => 'required|string',
            'status_penulis' => 'required|string',
            'status_artikel' => 'required|string',
            'file_artikel' => 'nullable|file|mimes:pdf|max:5120',
            'file_naskah' => 'nullable|file|mimes:pdf|max:5120',
            'file_bukti_submit' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        // Simpan / Update Laporan Utama
        $laporan = \App\Models\LaporanAkhir::firstOrCreate(
            ['id_proposal' => $id_proposal],
            ['tahun_ke' => 1, 'status' => 'DRAFT']
        );

        $laporan->ringkasan = $request->ringkasan;
        $laporan->keyword = $request->keyword;
        $laporan->persentase_dana_terserap = $request->persentase_dana_terserap;
        $laporan->url_video_profile = $request->url_video_profile;

        if ($request->hasFile('file_substansi')) {
            $laporan->file_substansi = $request->file('file_substansi')->store('lapakhir/' . $id_proposal, 'public');
        }
        if ($request->hasFile('file_poster')) {
            $laporan->file_poster = $request->file('file_poster')->store('lapakhir/' . $id_proposal, 'public');
        }

        // Jika user klik "Submit Final", ubah status
        if ($request->has('submit_final')) {
            $laporan->status = 'SUBMITTED';
            $laporan->tanggal_submit = now();
        }
        $laporan->save();

        // --- Simpan Bukti Pengeluaran (1 item MVP) ---
        $kuitansiData = [
            'deskripsi' => $request->deskripsi_kuitansi,
            'jumlah' => $request->jumlah_kuitansi,
            'tanggal' => date('Y-m-d')
        ];
        if ($request->hasFile('file_kuitansi')) {
            $kuitansiData['file_path'] = $request->file('file_kuitansi')->store('lapakhir_bukti/' . $id_proposal, 'public');
        }
        \App\Models\LapakhirBuktiPengeluaran::updateOrCreate(
            ['id_lapakhir' => $laporan->id_lapakhir], // Anggap 1 kuitansi untuk MVP
            $kuitansiData
        );

        // --- Simpan Luaran Wajib (1 item MVP) ---
        $luaranData = [
            'judul_artikel' => $request->judul_artikel,
            'nama_jurnal' => $request->nama_jurnal,
            'eissn' => $request->eissn,
            'lembaga_indeks' => $request->lembaga_indeks,
            'status_penulis' => $request->status_penulis,
            'status_artikel' => $request->status_artikel,
            'url_jurnal' => $request->url_jurnal
        ];
        if ($request->hasFile('file_artikel')) {
            $luaranData['file_dokumen'] = $request->file('file_artikel')->store('lapakhir_luaran/' . $id_proposal, 'public');
        }
        if ($request->hasFile('file_naskah')) {
            $luaranData['file_naskah'] = $request->file('file_naskah')->store('lapakhir_luaran/' . $id_proposal, 'public');
        }
        if ($request->hasFile('file_bukti_submit')) {
            $luaranData['file_bukti_submit'] = $request->file('file_bukti_submit')->store('lapakhir_luaran/' . $id_proposal, 'public');
        }
        \App\Models\LapakhirLuaranWajib::updateOrCreate(
            ['id_lapakhir' => $laporan->id_lapakhir],
            $luaranData
        );

        return back()->with('success', 'Laporan Akhir berhasil disimpan.');
    }

    // ==========================================
    // PENGABDIAN
    // ==========================================

    public function indexPengabdian()
    {
        $id_dosen = Auth::user()->id_dosen;
        $proposals = ProposalPenelitian::with(['skema', 'tahunAnggaran'])
            ->where(function ($q) use ($id_dosen) {
                $q->where('id_ketua', $id_dosen)
                  ->orWhereHas('anggotaDosen', function ($q2) use ($id_dosen) {
                      $q2->where('id_dosen', $id_dosen);
                  });
            })
            ->where('status', 'DISETUJUI')
            ->whereHas('skema', function ($q) {
                $q->where('jenis_skema', 'PENGABDIAN');
            })
            ->orderBy('tahun_usulan', 'desc')
            ->paginate(15);

        return view('dosen.pengabdian.pelaksanaan.index', compact('proposals'));
    }

    public function logbookPengabdian($id_proposal)
    {
        $proposal = ProposalPenelitian::with(['skema'])
            ->whereHas('skema', function ($q) {
                $q->where('jenis_skema', 'PENGABDIAN');
            })->findOrFail($id_proposal);

        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        $logbooks = CatatanHarian::with('berkas')
            ->where('id_proposal', $id_proposal)
            ->orderBy('tanggal_kegiatan', 'desc')
            ->get();

        return view('dosen.pengabdian.pelaksanaan.logbook', compact('proposal', 'logbooks'));
    }

    public function storeLogbookPengabdian(Request $request, $id_proposal)
    {
        $request->validate([
            'tanggal_kegiatan' => 'required|date',
            'uraian_kegiatan' => 'required|string',
            'persentase_kemajuan' => 'required|numeric|min:0|max:100',
            'file_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENGABDIAN');
        })->findOrFail($id_proposal);
        
        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        $catatan = CatatanHarian::create([
            'id_proposal' => $id_proposal,
            'id_pengguna' => Auth::user()->id_pengguna,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'uraian_kegiatan' => $request->uraian_kegiatan,
            'persentase_kemajuan' => $request->persentase_kemajuan,
            'total_berkas_upload' => $request->hasFile('file_bukti') ? 1 : 0
        ]);

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('logbook_bukti/' . $id_proposal, $fileName, 'public');

            CatatanHarianBerkas::insert([
                'id_catatan' => $catatan->id_catatan,
                'nama_berkas' => $fileName,
                'file_path' => $path,
                'ukuran_file' => $file->getSize(),
                'created_at' => now()
            ]);
        }

        return back()->with('success', 'Catatan Harian berhasil ditambahkan.');
    }

    public function destroyLogbookPengabdian($id_proposal, $id_catatan)
    {
        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENGABDIAN');
        })->findOrFail($id_proposal);

        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        $catatan = CatatanHarian::where('id_proposal', $id_proposal)->findOrFail($id_catatan);
        
        foreach ($catatan->berkas as $berkas) {
            if (Storage::disk('public')->exists($berkas->file_path)) {
                Storage::disk('public')->delete($berkas->file_path);
            }
        }
        CatatanHarianBerkas::where('id_catatan', $id_catatan)->delete();
        
        $catatan->delete();

        return back()->with('success', 'Catatan Harian beserta file buktinya berhasil dihapus.');
    }

    public function laporanAkhirPengabdian($id_proposal)
    {
        $proposal = ProposalPenelitian::with(['skema', 'rab'])
            ->whereHas('skema', function ($q) {
                $q->where('jenis_skema', 'PENGABDIAN');
            })->findOrFail($id_proposal);

        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        $laporan = \App\Models\LaporanAkhir::with(['buktiPengeluaran', 'luaranWajib'])
            ->where('id_proposal', $id_proposal)
            ->first();

        return view('dosen.pengabdian.pelaksanaan.laporan_akhir', compact('proposal', 'laporan'));
    }

    public function storeLaporanAkhirPengabdian(Request $request, $id_proposal)
    {
        $proposal = ProposalPenelitian::whereHas('skema', function ($q) {
            $q->where('jenis_skema', 'PENGABDIAN');
        })->findOrFail($id_proposal);
        
        $isKetuaOrAnggota = $proposal->id_ketua == Auth::user()->id_dosen || $proposal->anggotaDosen()->where('id_dosen', Auth::user()->id_dosen)->exists();
        if (!$isKetuaOrAnggota) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'ringkasan' => 'required|string',
            'keyword' => 'required|string',
            'persentase_dana_terserap' => 'required|numeric|min:0|max:100',
            'file_substansi' => 'nullable|file|mimes:pdf|max:10240',
            'file_poster' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'url_video_profile' => 'nullable|url',
            'deskripsi_kuitansi' => 'required|string',
            'jumlah_kuitansi' => 'required|numeric|min:1',
            'file_kuitansi' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'judul_artikel' => 'required|string',
            'nama_jurnal' => 'required|string',
            'eissn' => 'required|string',
            'lembaga_indeks' => 'required|string',
            'status_penulis' => 'required|string',
            'status_artikel' => 'required|string',
            'file_artikel' => 'nullable|file|mimes:pdf|max:5120',
            'file_naskah' => 'nullable|file|mimes:pdf|max:5120',
            'file_bukti_submit' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $laporan = \App\Models\LaporanAkhir::firstOrCreate(
            ['id_proposal' => $id_proposal],
            ['tahun_ke' => 1, 'status' => 'DRAFT']
        );

        $laporan->ringkasan = $request->ringkasan;
        $laporan->keyword = $request->keyword;
        $laporan->persentase_dana_terserap = $request->persentase_dana_terserap;
        $laporan->url_video_profile = $request->url_video_profile;

        if ($request->hasFile('file_substansi')) {
            $laporan->file_substansi = $request->file('file_substansi')->store('lapakhir/' . $id_proposal, 'public');
        }
        if ($request->hasFile('file_poster')) {
            $laporan->file_poster = $request->file('file_poster')->store('lapakhir/' . $id_proposal, 'public');
        }

        if ($request->has('submit_final')) {
            $laporan->status = 'SUBMITTED';
            $laporan->tanggal_submit = now();
        }
        $laporan->save();

        $kuitansiData = [
            'deskripsi' => $request->deskripsi_kuitansi,
            'jumlah' => $request->jumlah_kuitansi,
            'tanggal' => date('Y-m-d')
        ];
        if ($request->hasFile('file_kuitansi')) {
            $kuitansiData['file_path'] = $request->file('file_kuitansi')->store('lapakhir_bukti/' . $id_proposal, 'public');
        }
        \App\Models\LapakhirBuktiPengeluaran::updateOrCreate(
            ['id_lapakhir' => $laporan->id_lapakhir],
            $kuitansiData
        );

        $luaranData = [
            'judul_artikel' => $request->judul_artikel,
            'nama_jurnal' => $request->nama_jurnal,
            'eissn' => $request->eissn,
            'lembaga_indeks' => $request->lembaga_indeks,
            'status_penulis' => $request->status_penulis,
            'status_artikel' => $request->status_artikel,
            'url_jurnal' => $request->url_jurnal
        ];
        if ($request->hasFile('file_artikel')) {
            $luaranData['file_dokumen'] = $request->file('file_artikel')->store('lapakhir_luaran/' . $id_proposal, 'public');
        }
        if ($request->hasFile('file_naskah')) {
            $luaranData['file_naskah'] = $request->file('file_naskah')->store('lapakhir_luaran/' . $id_proposal, 'public');
        }
        if ($request->hasFile('file_bukti_submit')) {
            $luaranData['file_bukti_submit'] = $request->file('file_bukti_submit')->store('lapakhir_luaran/' . $id_proposal, 'public');
        }
        \App\Models\LapakhirLuaranWajib::updateOrCreate(
            ['id_lapakhir' => $laporan->id_lapakhir],
            $luaranData
        );

        return back()->with('success', 'Laporan Akhir berhasil disimpan.');
    }
}
