<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokRiset extends Model
{
    use HasFactory;

    protected $table = 'penelitian_kelompok_riset';
    protected $primaryKey = 'id_klp_riset';

    protected $fillable = [
        'id_proposal',
        'nama_kelompok',
        'deskripsi'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}
