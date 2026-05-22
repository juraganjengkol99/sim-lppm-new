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
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
    ];

    /**
     * Get the base64 encoded data URI of the logo for reports/PDFs.
     *
     * @return string|null
     */
    public function getLogoB64Attribute()
    {
        if (!$this->logo_aplikasi) {
            return null;
        }

        try {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->logo_aplikasi)) {
                $content = \Illuminate\Support\Facades\Storage::disk('public')->get($this->logo_aplikasi);
                $mime = \Illuminate\Support\Facades\Storage::disk('public')->mimeType($this->logo_aplikasi) ?: 'image/png';
                return 'data:' . $mime . ';base64,' . base64_encode($content);
            }
            if (\Illuminate\Support\Facades\Storage::exists($this->logo_aplikasi)) {
                $content = \Illuminate\Support\Facades\Storage::get($this->logo_aplikasi);
                $mime = \Illuminate\Support\Facades\Storage::mimeType($this->logo_aplikasi) ?: 'image/png';
                return 'data:' . $mime . ';base64,' . base64_encode($content);
            }
        } catch (\Exception $e) {
            // Ignore error and fallback
        }

        return null;
    }
}

