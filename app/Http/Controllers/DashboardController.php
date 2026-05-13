<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ProposalPenelitian;
use App\Models\LaporanAkhir;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Base Query untuk Proposal
        $proposalQuery = ProposalPenelitian::query();
        $laporanQuery = LaporanAkhir::query();

        // Jika Dosen, filter hanya miliknya
        if ($user->isDosen()) {
            $proposalQuery->where('id_ketua', $user->id_dosen);
            $laporanQuery->whereHas('proposal', function($q) use ($user) {
                $q->where('id_ketua', $user->id_dosen);
            });
        }

        // Metrik KPI
        $totalProposal = (clone $proposalQuery)->count();
        $totalDidanai = (clone $proposalQuery)->where('status', 'DISETUJUI')->count();
        $totalSerapan = (clone $laporanQuery)->where('status', 'SUBMITTED')->with('buktiPengeluaran')->get()->sum(function($laporan) {
            return $laporan->buktiPengeluaran->sum('jumlah');
        });
        
        $totalLuaran = (clone $laporanQuery)->where('status', 'SUBMITTED')->with('luaranWajib')->get()->sum(function($laporan) {
            return $laporan->luaranWajib->whereIn('status_artikel', ['ACCEPTED', 'PUBLISHED'])->count();
        });

        // Data Grafik: Status Proposal (Pie Chart)
        $statusRaw = (clone $proposalQuery)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();
            
        $chartStatus = [
            'labels' => $statusRaw->pluck('status')->toArray(),
            'data' => $statusRaw->pluck('total')->toArray(),
        ];

        // Data Grafik: Usulan per Tahun & Jenis Skema (Bar Chart)
        // Gabung tabel proposal dan skema untuk dapat jenis
        $tahunRaw = (clone $proposalQuery)
            ->join('mst_skema', 'penelitian_proposal.id_skema', '=', 'mst_skema.id_skema')
            ->select('tahun_usulan', 'mst_skema.jenis_skema', DB::raw('count(*) as total'))
            ->groupBy('tahun_usulan', 'mst_skema.jenis_skema')
            ->orderBy('tahun_usulan')
            ->get();

        $tahunLabels = $tahunRaw->pluck('tahun_usulan')->unique()->values()->toArray();
        
        $dataPenelitian = [];
        $dataPengabdian = [];
        
        foreach ($tahunLabels as $tahun) {
            $penelitian = $tahunRaw->where('tahun_usulan', $tahun)->where('jenis_skema', 'PENELITIAN')->first();
            $pengabdian = $tahunRaw->where('tahun_usulan', $tahun)->where('jenis_skema', 'PENGABDIAN')->first();
            
            $dataPenelitian[] = $penelitian ? $penelitian->total : 0;
            $dataPengabdian[] = $pengabdian ? $pengabdian->total : 0;
        }

        $chartTahun = [
            'labels' => $tahunLabels,
            'penelitian' => $dataPenelitian,
            'pengabdian' => $dataPengabdian
        ];

        return view('dashboard', compact(
            'totalProposal', 
            'totalDidanai', 
            'totalSerapan', 
            'totalLuaran',
            'chartStatus',
            'chartTahun'
        ));
    }
}
