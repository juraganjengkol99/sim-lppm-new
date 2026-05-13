<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BidangFokusSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_bidang' => 'BF01', 'nama_bidang' => 'Ketahanan Pangan', 'deskripsi' => 'Fokus pada riset teknologi pangan dan agrikultur'],
            ['kode_bidang' => 'BF02', 'nama_bidang' => 'Kesehatan dan Obat', 'deskripsi' => 'Riset medis, kesehatan masyarakat, dan farmasi'],
            ['kode_bidang' => 'BF03', 'nama_bidang' => 'Energi Baru dan Terbarukan', 'deskripsi' => 'Riset energi alternatif yang berkelanjutan'],
            ['kode_bidang' => 'BF04', 'nama_bidang' => 'Teknologi Informasi dan Komunikasi', 'deskripsi' => 'Pengembangan software, AI, keamanan siber, dan infrastruktur IT'],
            ['kode_bidang' => 'BF05', 'nama_bidang' => 'Sosial Humaniora, Seni, dan Pendidikan', 'deskripsi' => 'Riset kebijakan publik, sosiologi, dan metode pembelajaran'],
        ];

        foreach ($data as $item) {
            DB::table('mst_bidang_fokus')->updateOrInsert(
                ['kode_bidang' => $item['kode_bidang']],
                array_merge($item, ['is_aktif' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
