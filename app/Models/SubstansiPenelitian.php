<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubstansiPenelitian extends Model
{
    use HasFactory;

    protected $table = 'penelitian_substansi';
    protected $primaryKey = 'id_substansi';

    protected $fillable = [
        'id_proposal',
        'rumusan_masalah',
        'uraian_kegiatan',
        'tujuan_penelitian',
        'tinjauan_pustaka',
        'state_of_art',
        'metode_penelitian',
        'kelayakan',
        'dampak_penelitian'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}
