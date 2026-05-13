<?php

namespace App\Exports;

use App\Models\ProposalPenelitian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProposalExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return ProposalPenelitian::with(['skema', 'ketua', 'tahunAnggaran', 'rab'])
            ->where('status', '!=', 'DRAFT')
            ->orderBy('tahun_usulan', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Proposal',
            'Judul',
            'Ketua Peneliti',
            'Skema',
            'Jenis Skema',
            'Tahun Usulan',
            'Status',
            'Total RAB (Rp)',
            'Tanggal Submit',
        ];
    }

    public function map($proposal): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $proposal->kode_proposal,
            $proposal->judul,
            $proposal->ketua->nama_lengkap ?? '-',
            $proposal->skema->nama_skema ?? '-',
            $proposal->skema->jenis_skema ?? '-',
            $proposal->tahun_usulan,
            $proposal->status,
            number_format($proposal->rab->sum('total'), 0, ',', '.'),
            $proposal->tanggal_submit ? \Carbon\Carbon::parse($proposal->tanggal_submit)->format('d/m/Y') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E40AF']]],
        ];
    }
}
