<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewerSK extends Model
{
    use HasFactory;

    protected $table = 'reviewer_sk';
    protected $primaryKey = 'id_sk';

    protected $fillable = [
        'nomor_sk',
        'judul_sk',
        'tanggal_sk',
        'file_sk_path',
        'id_tahun',
        'id_operator',
        'keterangan'
    ];
}
