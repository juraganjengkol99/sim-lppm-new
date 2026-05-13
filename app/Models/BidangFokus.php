<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidangFokus extends Model
{
    use HasFactory;

    protected $table = 'mst_bidang_fokus';
    protected $primaryKey = 'id_bidang';

    protected $fillable = [
        'kode_bidang',
        'nama_bidang',
        'deskripsi',
        'is_aktif'
    ];
}
