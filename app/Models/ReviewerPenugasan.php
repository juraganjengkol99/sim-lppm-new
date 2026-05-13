<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewerPenugasan extends Model
{
    use HasFactory;

    protected $table = 'reviewer_penugasan';
    protected $primaryKey = 'id_penugasan';

    protected $fillable = [
        'id_proposal',
        'id_reviewer',
        'id_sk',
        'id_operator',
        'tanggal_tugas',
        'batas_review',
        'status',
        'notif_terkirim'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function reviewer()
    {
        return $this->belongsTo(Dosen::class, 'id_reviewer', 'id_dosen');
    }

    public function sk()
    {
        return $this->belongsTo(ReviewerSK::class, 'id_sk', 'id_sk');
    }

    public function formPenilaian()
    {
        return $this->hasOne(ReviewerFormPenilaian::class, 'id_penugasan', 'id_penugasan');
    }
}
