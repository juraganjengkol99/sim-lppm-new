<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewerFormPenilaian extends Model
{
    use HasFactory;

    protected $table = 'reviewer_form_penilaian';
    protected $primaryKey = 'id_penilaian';

    protected $fillable = [
        'id_penugasan',
        'kebaruan_kontribusi_ilmiah',
        'kesesuaian_roadmap_prodi',
        'rumusan_masalah_tujuan',
        'tinjauan_pustaka_state_of_art',
        'metode_penelitian',
        'kelayakan',
        'luaran_penelitian',
        'rab',
        'dampak_penelitian',
        'rekomendasi',
        'note_reviewer',
        'total_skor',
        'tanggal_review'
    ];

    public function penugasan()
    {
        return $this->belongsTo(ReviewerPenugasan::class, 'id_penugasan', 'id_penugasan');
    }
}
