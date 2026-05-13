<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProposalPenelitian;
use Illuminate\Http\Request;

class RekapitulasiController extends Controller
{
    public function index()
    {
        $proposals = ProposalPenelitian::with(['skema', 'ketua', 'tahunAnggaran', 'rab'])
            ->where('status', '!=', 'DRAFT')
            ->orderBy('tahun_usulan', 'desc')
            ->paginate(20);

        return view('admin.rekapitulasi.index', compact('proposals'));
    }

    public function exportPdf(Request $request)
    {
        $proposals = ProposalPenelitian::with(['skema', 'ketua', 'tahunAnggaran', 'rab'])
            ->where('status', '!=', 'DRAFT')
            ->orderBy('tahun_usulan', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.rekap_proposal', compact('proposals'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('rekapitulasi_proposal_' . date('Ymd') . '.pdf');
    }

    public function exportExcel()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ProposalExport(),
            'rekapitulasi_proposal_' . date('Ymd') . '.xlsx'
        );
    }

    public function cetakSpk($id_proposal)
    {
        $proposal = ProposalPenelitian::with(['skema', 'ketua', 'tahunAnggaran', 'rab', 'anggotaDosen.dosen'])
            ->findOrFail($id_proposal);

        if ($proposal->status !== 'DISETUJUI' && $proposal->status !== 'SELESAI') {
            return back()->with('error', 'SPK hanya dapat dicetak untuk proposal yang berstatus DISETUJUI.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.spk_kontrak', compact('proposal'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('SPK_' . $proposal->kode_proposal . '.pdf');
    }
}
