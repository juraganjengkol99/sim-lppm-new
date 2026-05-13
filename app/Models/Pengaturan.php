<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'mst_pengaturan';
    protected $primaryKey = 'id_pengaturan';

    protected $fillable = [
        'nama_aplikasi',
        'nama_institusi',
        'email_kontak',
        'no_telp',
        'alamat',
        'logo_aplikasi',
        'favicon',
        'versi_aplikasi',
        'footer_text',
        'warna_primer',
        'warna_sekunder',
        'warna_aksen',
        'warna_sidebar',
        'bg_landing_page',
        'video_url',
    ];
}
