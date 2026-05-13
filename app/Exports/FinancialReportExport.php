<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinancialReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Proposal',
            'Ketua',
            'Unit Kerja',
            'Skema',
            'Termin',
            'Jumlah (Rp)',
            'Keterangan'
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;
        
        return [
            $no,
            \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y'),
            $row->proposal->judul,
            $row->proposal->ketua->nama_lengkap ?? '-',
            $row->proposal->ketua->unitKerja->nama_unit ?? '-',
            $row->proposal->skema->nama_skema ?? '-',
            'Termin ' . $row->termin,
            $row->jumlah,
            $row->keterangan ?? '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
