<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenelitianLogStatus extends Model
{
    protected $table = 'penelitian_log_status';
    protected $primaryKey = 'id_log';
    public $timestamps = false; // database uses useCurrent() for created_at

    protected $fillable = [
        'id_proposal',
        'status_lama',
        'status_baru',
        'id_pengguna',
        'keterangan'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
