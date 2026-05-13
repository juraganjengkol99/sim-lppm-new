<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanaPencairan extends Model
{
    protected $table = 'dana_pencairan';
    protected $primaryKey = 'id_pencairan';

    protected $fillable = [
        'id_proposal',
        'termin',
        'jumlah',
        'tanggal',
        'id_operator',
        'keterangan',
        'file_bukti',
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}
