<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\ProposalPenelitian;
use App\Models\DanaPencairan;
use App\Models\Dosen;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PimpinanController extends Controller
{
    public function index()
    {
        // 1. Statistik Ringkasan
        $totalProposal  = ProposalPenelitian::count();
        $totalDisetujui = ProposalPenelitian::where('status', 'DISETUJUI')->count();
        $totalDitolak   = ProposalPenelitian::where('status', 'DITOLAK')->count();
        $totalDiajukan  = ProposalPenelitian::whereIn('status', ['DIAJUKAN', 'DIREVIEW'])->count();
        $totalDosen     = Dosen::count();
        $totalDanaCair  = DanaPencairan::sum('jumlah');

        // Approval rate
        $approvalRate = $totalProposal > 0 ? round(($totalDisetujui / $totalProposal) * 100, 1) : 0;

        $stats = [
            'total_proposal'  => $totalProposal,
            'total_disetujui' => $totalDisetujui,
            'total_ditolak'   => $totalDitolak,
            'total_diajukan'  => $totalDiajukan,
            'total_dosen'     => $totalDosen,
            'total_dana_cair' => $totalDanaCair,
            'approval_rate'   => $approvalRate,
        ];

        // 2. Grafik: Tren Usulan 5 Tahun Terakhir
        $trenUsulan = ProposalPenelitian::select('tahun_usulan', DB::raw('count(*) as total'))
            ->groupBy('tahun_usulan')
            ->orderBy('tahun_usulan', 'desc')
            ->limit(5)
            ->get()
            ->reverse()
            ->values();

        // 3. Grafik: Jenis Kegiatan
        $jenisKegiatan = DB::table('penelitian_proposal')
            ->join('mst_skema', 'penelitian_proposal.id_skema', '=', 'mst_skema.id_skema')
            ->select('mst_skema.jenis_skema', DB::raw('count(*) as total'))
            ->groupBy('mst_skema.jenis_skema')
            ->get();

        // 4. Grafik: Status breakdown
        $statusBreakdown = ProposalPenelitian::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        // 5. Performa Unit Kerja (Top 7)
        $topUnits = DB::table('penelitian_proposal')
            ->join('mst_dosen', 'penelitian_proposal.id_ketua', '=', 'mst_dosen.id_dosen')
            ->join('mst_unit_kerja', 'mst_dosen.id_unit', '=', 'mst_unit_kerja.id_unit')
            ->select('mst_unit_kerja.nama_unit', DB::raw('count(*) as total'))
            ->groupBy('mst_unit_kerja.nama_unit')
            ->orderBy('total', 'desc')
            ->limit(7)
            ->get();

        // 6. Daftar Usulan Terbaru
        $recentProposals = ProposalPenelitian::with(['skema', 'ketua.unitKerja'])
            ->orderBy('created_at', 'desc')
            ->limit(15)
            ->get();

        // 7. Dana per Unit Kerja (Top 5)
        $danaPerUnit = DB::table('penelitian_proposal')
            ->join('mst_dosen', 'penelitian_proposal.id_ketua', '=', 'mst_dosen.id_dosen')
            ->join('mst_unit_kerja', 'mst_dosen.id_unit', '=', 'mst_unit_kerja.id_unit')
            ->join('dana_pencairan', 'penelitian_proposal.id_proposal', '=', 'dana_pencairan.id_proposal')
            ->select('mst_unit_kerja.nama_unit', DB::raw('sum(dana_pencairan.jumlah) as total_dana'))
            ->groupBy('mst_unit_kerja.nama_unit')
            ->orderBy('total_dana', 'desc')
            ->limit(5)
            ->get();

        return view('pimpinan.dashboard', compact(
            'stats', 'jenisKegiatan', 'trenUsulan', 'topUnits',
            'recentProposals', 'statusBreakdown', 'danaPerUnit'
        ));
    }

    public function laporan(Request $request)
    {
        $query = ProposalPenelitian::with(['skema', 'ketua.unitKerja']);

        if ($request->filled('tahun')) {
            $query->where('tahun_usulan', $request->tahun);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jenis')) {
            $jenis = $request->jenis;
            $query->whereHas('skema', fn($q) => $q->where('jenis_skema', $jenis));
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhereHas('ketua', fn($dq) => $dq->where('nama_lengkap', 'like', "%{$search}%"));
            });
        }

        $proposals  = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $tahunList  = ProposalPenelitian::select('tahun_usulan')->distinct()->orderBy('tahun_usulan', 'desc')->pluck('tahun_usulan');
        $statusList = ['DIAJUKAN', 'DIREVIEW', 'DISETUJUI', 'DITOLAK', 'DRAFT'];
        $jenisList  = DB::table('mst_skema')->select('jenis_skema')->distinct()->pluck('jenis_skema');
        $summary    = ['total_filtered' => $query->count()];

        return view('pimpinan.laporan', compact('proposals', 'tahunList', 'statusList', 'jenisList', 'summary'));
    }

    public function detail($id_proposal)
    {
        $proposal = ProposalPenelitian::with([
            'skema', 'ketua.unitKerja',
            'anggotaDosen.dosen', 'anggotaNonDosen',
            'rab', 'luaran', 'substansi', 'mitra', 'pencairan', 'laporanAkhir',
        ])->findOrFail($id_proposal);

        return response()->json([
            'judul'         => $proposal->judul,
            'kode'          => $proposal->kode_proposal,
            'status'        => $proposal->status,
            'tahun'         => $proposal->tahun_usulan,
            'skema'         => $proposal->skema->nama_skema ?? '-',
            'jenis_skema'   => $proposal->skema->jenis_skema ?? '-',
            'lama'          => $proposal->lama_kegiatan,
            'ketua'         => $proposal->ketua->nama_lengkap ?? '-',
            'nidn_ketua'    => $proposal->ketua->nidn ?? '-',
            'unit'          => $proposal->ketua->unitKerja->nama_unit ?? '-',
            'anggota_dosen' => $proposal->anggotaDosen->map(fn($a) => [
                'nama'  => $a->dosen->nama_lengkap ?? '-',
                'nidn'  => $a->dosen->nidn ?? '-',
                'peran' => $a->peran,
            ]),
            'anggota_mhs'   => $proposal->anggotaNonDosen->map(fn($m) => [
                'nama' => $m->nama_lengkap ?? '-',
                'nim'  => $m->nomor_identitas ?? '-',
            ]),
            'total_rab'       => $proposal->rab->sum('total'),
            'total_cair'      => $proposal->pencairan->sum('jumlah'),
            'luaran_count'    => $proposal->luaran->count(),
            'has_laporan'     => !is_null($proposal->laporanAkhir),
            'ringkasan'       => $proposal->substansi->uraian_kegiatan ?? '-',
            'tanggal_submit'  => $proposal->tanggal_submit?->format('d/m/Y') ?? '-',
        ]);
    }

    public function cetakProposal($id_proposal)
    {
        $proposal = ProposalPenelitian::with([
            'skema', 'ketua.unitKerja',
            'anggotaDosen.dosen.unitKerja', 'anggotaNonDosen',
            'rab', 'luaran', 'substansi', 'mitra',
        ])->findOrFail($id_proposal);

        $pdf = Pdf::loadView('pdf.proposal-bima', compact('proposal'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Proposal_' . ($proposal->kode_proposal ?? $proposal->id_proposal) . '.pdf');
    }
}
