<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DanaDiusulkan extends Model
{
    use HasFactory;

    protected $table = 'penelitian_dana_diusulkan';
    protected $primaryKey = 'id_dana';

    protected $fillable = [
        'id_proposal',
        'tahun_ke',
        'total_dana',
        'dana_disetujui',
        'keterangan'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}
