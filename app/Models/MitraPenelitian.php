<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraPenelitian extends Model
{
    use HasFactory;

    protected $table = 'penelitian_mitra';
    protected $primaryKey = 'id_mitra';

    protected $fillable = [
        'id_proposal',
        'nama_mitra',
        'institusi',
        'alamat_institusi',
        'surel',
        'surat_kesanggupan_path',
        'dana_kontribusi',
        'keterangan'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}
