<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // ============================================================
        // 1. UNIT KERJA
        // ============================================================
        DB::table('mst_unit_kerja')->insert([
            ['kode_unit' => 'UH-00', 'nama_unit' => 'Universitas Horizon',          'jenis_unit' => 'UNIVERSITAS', 'id_unit_induk' => null, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_unit' => 'LPPM',  'nama_unit' => 'LPPM Universitas Horizon',     'jenis_unit' => 'LEMBAGA',     'id_unit_induk' => 1,    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_unit' => 'FIKT',  'nama_unit' => 'Fakultas Ilmu Komputer & TI',  'jenis_unit' => 'FAKULTAS',    'id_unit_induk' => 1,    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_unit' => 'FE',    'nama_unit' => 'Fakultas Ekonomi & Bisnis',    'jenis_unit' => 'FAKULTAS',    'id_unit_induk' => 1,    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_unit' => 'FH',    'nama_unit' => 'Fakultas Hukum',               'jenis_unit' => 'FAKULTAS',    'id_unit_induk' => 1,    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_unit' => 'TI',    'nama_unit' => 'Prodi Teknik Informatika',     'jenis_unit' => 'PRODI',       'id_unit_induk' => 3,    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_unit' => 'SI',    'nama_unit' => 'Prodi Sistem Informasi',       'jenis_unit' => 'PRODI',       'id_unit_induk' => 3,    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_unit' => 'MNJ',   'nama_unit' => 'Prodi Manajemen',              'jenis_unit' => 'PRODI',       'id_unit_induk' => 4,    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ============================================================
        // 2. DOSEN SAMPLE
        // ============================================================
        DB::table('mst_dosen')->insert([
            [
                'nidn' => '0001010001', 'nip' => '198001012010011001',
                'nama_lengkap' => 'Dr. Ahmad Fauzi, M.Kom.',
                'gelar_depan' => 'Dr.', 'gelar_belakang' => 'M.Kom.',
                'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1980-01-01',
                'email' => 'ahmad.fauzi@horizon.ac.id', 'no_hp' => '081234567890',
                'id_unit' => 6, 'jabatan_fungsional' => 'Lektor Kepala',
                'pangkat_golongan' => 'IV/b', 'pendidikan_terakhir' => 'S3',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'nidn' => '0002020002', 'nip' => '198502022011012002',
                'nama_lengkap' => 'Siti Rahayu, S.T., M.T.',
                'gelar_depan' => null, 'gelar_belakang' => 'S.T., M.T.',
                'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1985-02-02',
                'email' => 'siti.rahayu@horizon.ac.id', 'no_hp' => '082345678901',
                'id_unit' => 7, 'jabatan_fungsional' => 'Lektor',
                'pangkat_golongan' => 'III/c', 'pendidikan_terakhir' => 'S2',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'nidn' => '0003030003', 'nip' => '199003032015011003',
                'nama_lengkap' => 'Budi Santoso, M.M.',
                'gelar_depan' => null, 'gelar_belakang' => 'M.M.',
                'jenis_kelamin' => 'L', 'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1990-03-03',
                'email' => 'budi.santoso@horizon.ac.id', 'no_hp' => '083456789012',
                'id_unit' => 8, 'jabatan_fungsional' => 'Asisten Ahli',
                'pangkat_golongan' => 'III/b', 'pendidikan_terakhir' => 'S2',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // ============================================================
        // 3. PENGGUNA (USERS)
        // ============================================================
        $password = Hash::make('FICT2024');

        DB::table('mst_pengguna')->insert([
            [
                'username' => 'admin',
                'email' => 'admin@horizon.ac.id',
                'password_hash' => $password,
                'role' => 'ADMIN',
                'id_dosen' => null, 'id_mahasiswa' => null, 'id_unit' => 2,
                'nama_lengkap' => 'Administrator LPPM',
                'no_hp' => '081111111111',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'username' => 'operator',
                'email' => 'operator@horizon.ac.id',
                'password_hash' => $password,
                'role' => 'OPERATOR',
                'id_dosen' => null, 'id_mahasiswa' => null, 'id_unit' => 2,
                'nama_lengkap' => 'Operator LPPM',
                'no_hp' => '082222222222',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'username' => 'ahmad.fauzi',
                'email' => 'ahmad.fauzi@horizon.ac.id',
                'password_hash' => $password,
                'role' => 'DOSEN',
                'id_dosen' => 1, 'id_mahasiswa' => null, 'id_unit' => 6,
                'nama_lengkap' => 'Dr. Ahmad Fauzi, M.Kom.',
                'no_hp' => '081234567890',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'username' => 'siti.rahayu',
                'email' => 'siti.rahayu@horizon.ac.id',
                'password_hash' => $password,
                'role' => 'REVIEWER',
                'id_dosen' => 2, 'id_mahasiswa' => null, 'id_unit' => 7,
                'nama_lengkap' => 'Siti Rahayu, S.T., M.T.',
                'no_hp' => '082345678901',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'username' => 'pimpinan',
                'email' => 'pimpinan@horizon.ac.id',
                'password_hash' => $password,
                'role' => 'PIMPINAN',
                'id_dosen' => null, 'id_mahasiswa' => null, 'id_unit' => 1,
                'nama_lengkap' => 'Rektor Universitas Horizon',
                'no_hp' => '085555555555',
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // ============================================================
        // 4. SKEMA PENELITIAN
        // ============================================================
        DB::table('mst_skema')->insert([
            ['kode_skema' => 'PDIT', 'nama_skema' => 'Penelitian Dasar Internal', 'jenis_skema' => 'PENELITIAN', 'kelompok_skema' => 'Internal', 'dana_min' => 5000000,  'dana_max' => 25000000,  'lama_kegiatan_min' => 6, 'lama_kegiatan_max' => 12, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_skema' => 'PTIT', 'nama_skema' => 'Penelitian Terapan Internal', 'jenis_skema' => 'PENELITIAN', 'kelompok_skema' => 'Internal', 'dana_min' => 10000000, 'dana_max' => 50000000,  'lama_kegiatan_min' => 6, 'lama_kegiatan_max' => 12, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_skema' => 'PDPR', 'nama_skema' => 'Penelitian Dasar (DIPA PT)', 'jenis_skema' => 'PENELITIAN', 'kelompok_skema' => 'Eksternal', 'dana_min' => 20000000, 'dana_max' => 150000000, 'lama_kegiatan_min' => 12, 'lama_kegiatan_max' => 36, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_skema' => 'PKMIT', 'nama_skema' => 'Pengabdian Kemitraan Internal', 'jenis_skema' => 'PENGABDIAN', 'kelompok_skema' => 'Internal', 'dana_min' => 5000000, 'dana_max' => 20000000, 'lama_kegiatan_min' => 3, 'lama_kegiatan_max' => 6, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_skema' => 'PKBM', 'nama_skema' => 'Pengabdian Berbasis Masyarakat', 'jenis_skema' => 'PENGABDIAN', 'kelompok_skema' => 'Internal', 'dana_min' => 5000000, 'dana_max' => 15000000, 'lama_kegiatan_min' => 3, 'lama_kegiatan_max' => 6, 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ============================================================
        // 5. TAHUN ANGGARAN
        // ============================================================
        DB::table('mst_tahun_anggaran')->insert([
            ['tahun' => '2024/2025', 'tanggal_buka' => '2024-01-01', 'tanggal_tutup' => '2024-03-31', 'is_aktif' => 0, 'keterangan' => 'Tahun Anggaran 2024/2025', 'created_at' => $now, 'updated_at' => $now],
            ['tahun' => '2025/2026', 'tanggal_buka' => '2025-01-01', 'tanggal_tutup' => '2025-03-31', 'is_aktif' => 1, 'keterangan' => 'Tahun Anggaran 2025/2026 (Aktif)', 'created_at' => $now, 'updated_at' => $now],
            ['tahun' => '2026/2027', 'tanggal_buka' => '2026-01-01', 'tanggal_tutup' => '2026-03-31', 'is_aktif' => 0, 'keterangan' => 'Tahun Anggaran 2026/2027 (Belum Dibuka)', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ============================================================
        // 6. BIDANG FOKUS
        // ============================================================
        DB::table('mst_bidang_fokus')->insert([
            ['kode_bidang' => 'BF01', 'nama_bidang' => 'Teknologi Informasi dan Komunikasi',   'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_bidang' => 'BF02', 'nama_bidang' => 'Energi Terbarukan',                    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_bidang' => 'BF03', 'nama_bidang' => 'Kesehatan dan Obat',                   'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_bidang' => 'BF04', 'nama_bidang' => 'Pangan dan Pertanian',                 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_bidang' => 'BF05', 'nama_bidang' => 'Sosial, Humaniora, Seni, dan Budaya',  'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_bidang' => 'BF06', 'nama_bidang' => 'Transportasi dan Maritim',             'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_bidang' => 'BF07', 'nama_bidang' => 'Pertahanan dan Keamanan',              'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['kode_bidang' => 'BF08', 'nama_bidang' => 'Material Maju',                        'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ============================================================
        // 7. RUMPUN ILMU
        // ============================================================
        DB::table('mst_rumpun_ilmu')->insert([
            ['kode_rumpun' => 'RI01', 'nama_rumpun' => 'Ilmu Komputer dan Matematika',   'id_rumpun_induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['kode_rumpun' => 'RI02', 'nama_rumpun' => 'Teknik',                          'id_rumpun_induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['kode_rumpun' => 'RI03', 'nama_rumpun' => 'Sosial dan Ekonomi',              'id_rumpun_induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['kode_rumpun' => 'RI04', 'nama_rumpun' => 'Kesehatan',                       'id_rumpun_induk' => null, 'created_at' => $now, 'updated_at' => $now],
            ['kode_rumpun' => 'RI01-1', 'nama_rumpun' => 'Informatika',                  'id_rumpun_induk' => 1,    'created_at' => $now, 'updated_at' => $now],
            ['kode_rumpun' => 'RI01-2', 'nama_rumpun' => 'Sistem Informasi',             'id_rumpun_induk' => 1,    'created_at' => $now, 'updated_at' => $now],
            ['kode_rumpun' => 'RI03-1', 'nama_rumpun' => 'Manajemen dan Bisnis',         'id_rumpun_induk' => 3,    'created_at' => $now, 'updated_at' => $now],
        ]);

        // ============================================================
        // 8. JENIS LUARAN
        // ============================================================
        DB::table('mst_jenis_luaran')->insert([
            ['nama_luaran' => 'Artikel Jurnal Nasional Terakreditasi',  'kategori' => 'WAJIB',    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_luaran' => 'Artikel Jurnal Internasional',           'kategori' => 'WAJIB',    'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_luaran' => 'Prosiding Seminar Nasional',             'kategori' => 'TAMBAHAN', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_luaran' => 'Prosiding Seminar Internasional',        'kategori' => 'TAMBAHAN', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_luaran' => 'Paten',                                  'kategori' => 'TAMBAHAN', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_luaran' => 'Buku Ber-ISBN',                          'kategori' => 'TAMBAHAN', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_luaran' => 'Prototype / Produk Teknologi',           'kategori' => 'TAMBAHAN', 'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ============================================================
        // 9. BIDANG STRATEGIS
        // ============================================================
        DB::table('mst_bidang_strategis')->insert([
            ['nama_strategis' => 'Ketahanan Pangan',          'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_strategis' => 'Ketahanan Energi',          'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_strategis' => 'Teknologi Kesehatan',       'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_strategis' => 'Transformasi Digital',      'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nama_strategis' => 'Pengembangan SDM',          'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
