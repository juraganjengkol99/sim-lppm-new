<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RumpunIlmuSeeder extends Seeder
{
    public function run(): void
    {
        // Masukkan Rumpun Induk
        $indukData = [
            ['kode_rumpun' => 'RI01', 'nama_rumpun' => 'Matematika dan Ilmu Pengetahuan Alam (MIPA)', 'id_rumpun_induk' => null],
            ['kode_rumpun' => 'RI02', 'nama_rumpun' => 'Ilmu Tanaman', 'id_rumpun_induk' => null],
            ['kode_rumpun' => 'RI03', 'nama_rumpun' => 'Ilmu Kedokteran', 'id_rumpun_induk' => null],
            ['kode_rumpun' => 'RI04', 'nama_rumpun' => 'Ilmu Teknik', 'id_rumpun_induk' => null],
            ['kode_rumpun' => 'RI05', 'nama_rumpun' => 'Ilmu Sosial', 'id_rumpun_induk' => null],
        ];

        foreach ($indukData as $item) {
            DB::table('mst_rumpun_ilmu')->updateOrInsert(
                ['kode_rumpun' => $item['kode_rumpun']],
                array_merge($item, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // Ambil ID Ilmu Teknik untuk sub-rumpun Komputer
        $teknik = DB::table('mst_rumpun_ilmu')->where('kode_rumpun', 'RI04')->first();

        if ($teknik) {
            $subData = [
                ['kode_rumpun' => 'RI041', 'nama_rumpun' => 'Teknik Informatika', 'id_rumpun_induk' => $teknik->id_rumpun],
                ['kode_rumpun' => 'RI042', 'nama_rumpun' => 'Sistem Informasi', 'id_rumpun_induk' => $teknik->id_rumpun],
                ['kode_rumpun' => 'RI043', 'nama_rumpun' => 'Ilmu Komputer', 'id_rumpun_induk' => $teknik->id_rumpun],
            ];

            foreach ($subData as $item) {
                DB::table('mst_rumpun_ilmu')->updateOrInsert(
                    ['kode_rumpun' => $item['kode_rumpun']],
                    array_merge($item, ['created_at' => now(), 'updated_at' => now()])
                );
            }
        }
    }
}
