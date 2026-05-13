<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\ProposalPenelitian;
use App\Models\DanaPencairan;
use App\Models\UnitKerja;
use App\Exports\FinancialReportExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $query = ProposalPenelitian::with(['skema', 'ketua', 'tahunAnggaran', 'rab', 'pencairan'])
            ->where(function($q) {
                $q->where('status', 'DISETUJUI')
                  ->orWhere('status', 'SELESAI');
            });

        // Filter by search
        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhereHas('ketua', function($q) use ($request) {
                      $q->where('nama_lengkap', 'like', '%' . $request->search . '%');
                  });
        }

        // Filter by Jenis Skema
        if ($request->jenis) {
            $query->whereHas('skema', function($q) use ($request) {
                $q->where('jenis_skema', $request->jenis);
            });
        }

        $proposals = $query->orderBy('tanggal_didanai', 'desc')->paginate(15);

        // Stats
        $stats = [
            'total_hibah' => \App\Models\RabPenelitian::whereHas('proposal', function($q) {
                $q->where('status', 'DISETUJUI')->orWhere('status', 'SELESAI');
            })->sum('total'),
            'total_cair' => DanaPencairan::sum('jumlah'),
        ];
        $stats['sisa'] = $stats['total_hibah'] - $stats['total_cair'];

        return view('keuangan.dashboard', compact('proposals', 'stats'));
    }

    public function cairkanTermin(Request $request, $id_proposal)
    {
        $request->validate([
            'termin'  => 'required|in:1,2',
            'jumlah'  => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $proposal = ProposalPenelitian::findOrFail($id_proposal);

        // Cek duplikasi termin
        $exists = DanaPencairan::where('id_proposal', $id_proposal)
            ->where('termin', $request->termin)
            ->exists();

        if ($exists) {
            return back()->with('error', "Termin {$request->termin} sudah dicairkan sebelumnya untuk proposal ini.");
        }

        $data = [
            'id_proposal'  => $id_proposal,
            'termin'       => $request->termin,
            'jumlah'       => $request->jumlah,
            'tanggal'      => $request->tanggal,
            'id_operator'  => Auth::user()->id_pengguna,
            'keterangan'   => $request->keterangan,
        ];

        if ($request->hasFile('file_bukti')) {
            $data['file_bukti'] = $request->file('file_bukti')->store('bukti_transfer', 'public');
        }

        DanaPencairan::create($data);

        // Notifikasi ke Dosen
        try {
            \App\Models\Notifikasi::create([
                'id_pengguna' => $proposal->ketua->pengguna->id_pengguna ?? null,
                'judul' => '💰 Pencairan Dana Termin ' . $request->termin,
                'isi'   => 'Dana Termin ' . $request->termin . ' sebesar Rp ' . number_format($request->jumlah, 0, ',', '.') . ' untuk proposal "' . $proposal->judul . '" telah dicairkan.',
                'is_read' => false,
            ]);
        } catch (\Exception $e) {}

        return back()->with('success', "Pencairan Termin {$request->termin} berhasil dicatat.");
    }

    public function laporan(Request $request)
    {
        $query = DanaPencairan::with(['proposal.skema', 'proposal.ketua.unitKerja']);

        // Filters
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }
        
        if ($request->id_unit) {
            $query->whereHas('proposal.ketua', function($q) use ($request) {
                $q->where('id_unit', $request->id_unit);
            });
        }

        if ($request->jenis) {
            $query->whereHas('proposal.skema', function($q) use ($request) {
                $q->where('jenis_skema', $request->jenis);
            });
        }

        $pencairan = $query->orderBy('tanggal', 'desc')->get();
        $units = UnitKerja::where('is_aktif', true)->orderBy('nama_unit')->get();

        $stats = [
            'total_pencairan' => $pencairan->sum('jumlah'),
            'count_transaksi' => $pencairan->count(),
        ];

        return view('keuangan.laporan', compact('pencairan', 'units', 'stats'));
    }

    public function exportExcel(Request $request)
    {
        $query = DanaPencairan::with(['proposal.skema', 'proposal.ketua.unitKerja']);

        // Same filters as laporan
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }
        if ($request->id_unit) {
            $query->whereHas('proposal.ketua', function($q) use ($request) {
                $q->where('id_unit', $request->id_unit);
            });
        }
        if ($request->jenis) {
            $query->whereHas('proposal.skema', function($q) use ($request) {
                $q->where('jenis_skema', $request->jenis);
            });
        }

        $data = $query->orderBy('tanggal', 'desc')->get();
        
        return Excel::download(new FinancialReportExport($data), 'Laporan_Keuangan_LPPM_' . date('Ymd_His') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = DanaPencairan::with(['proposal.skema', 'proposal.ketua.unitKerja']);

        // Same filters as laporan
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }
        if ($request->id_unit) {
            $query->whereHas('proposal.ketua', function($q) use ($request) {
                $q->where('id_unit', $request->id_unit);
            });
        }
        if ($request->jenis) {
            $query->whereHas('proposal.skema', function($q) use ($request) {
                $q->where('jenis_skema', $request->jenis);
            });
        }

        $pencairan = $query->orderBy('tanggal', 'desc')->get();
        
        $pdf = Pdf::loadView('pdf.laporan_keuangan', compact('pencairan'))
                  ->setPaper('a4', 'landscape');
                  
        return $pdf->download('Laporan_Keuangan_LPPM_' . date('Ymd_His') . '.pdf');
    }
}
