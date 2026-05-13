<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RabPenelitian extends Model
{
    use HasFactory;

    protected $table = 'penelitian_rab';
    protected $primaryKey = 'id_rab';

    protected $fillable = [
        'id_proposal',
        'tahun_ke',
        'kelompok',
        'komponen',
        'item',
        'satuan',
        'harga_satuan',
        'volume',
        'total',
        'urutan',
        'keterangan'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}
