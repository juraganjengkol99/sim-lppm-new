<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1. mst_unit_kerja
        Schema::create('mst_unit_kerja', function (Blueprint $table) {
            $table->increments('id_unit');
            $table->string('kode_unit', 20)->unique();
            $table->string('nama_unit', 200);
            $table->string('jenis_unit', 20)->default('PRODI');
            $table->unsignedInteger('id_unit_induk')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // Self-referencing FK (SQL Server: no cascade to avoid cycle error)
        Schema::table('mst_unit_kerja', function (Blueprint $table) {
            $table->foreign('id_unit_induk')->references('id_unit')->on('mst_unit_kerja')->onDelete('no action');
        });

        // 2. mst_dosen
        Schema::create('mst_dosen', function (Blueprint $table) {
            $table->increments('id_dosen');
            $table->string('nidn', 20)->unique();
            $table->string('nip', 30)->nullable();
            $table->string('nama_lengkap', 200);
            $table->string('gelar_depan', 50)->nullable();
            $table->string('gelar_belakang', 50)->nullable();
            $table->string('jenis_kelamin', 1);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('email', 150)->unique();
            $table->string('no_hp', 20)->nullable();
            $table->unsignedInteger('id_unit');
            $table->string('jabatan_fungsional', 100)->nullable();
            $table->string('pangkat_golongan', 50)->nullable();
            $table->string('pendidikan_terakhir', 5)->nullable();
            $table->string('sinta_id', 50)->nullable();
            $table->decimal('sinta_score_3yr', 10, 2)->nullable();
            $table->decimal('sinta_score_overall', 10, 2)->nullable();
            $table->unsignedInteger('h_index')->nullable();
            $table->string('google_scholar_id', 100)->nullable();
            $table->string('scopus_id', 100)->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('mst_unit_kerja');
        });

        // 3. mst_mahasiswa
        Schema::create('mst_mahasiswa', function (Blueprint $table) {
            $table->increments('id_mahasiswa');
            $table->string('nim', 20)->unique();
            $table->string('nama_lengkap', 200);
            $table->string('jenis_kelamin', 1);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('email', 150)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->unsignedInteger('id_unit');
            $table->tinyInteger('semester')->unsigned()->nullable();
            $table->smallInteger('tahun_angkatan')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('mst_unit_kerja');
        });

        // 4. mst_skema
        Schema::create('mst_skema', function (Blueprint $table) {
            $table->increments('id_skema');
            $table->string('kode_skema', 20)->unique();
            $table->string('nama_skema', 200);
            $table->string('jenis_skema', 20)->default('PENELITIAN');
            $table->string('kelompok_skema', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('dana_min')->nullable();
            $table->unsignedBigInteger('dana_max')->nullable();
            $table->tinyInteger('lama_kegiatan_min')->unsigned()->nullable();
            $table->tinyInteger('lama_kegiatan_max')->unsigned()->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // 5. mst_tahun_anggaran
        Schema::create('mst_tahun_anggaran', function (Blueprint $table) {
            $table->increments('id_tahun');
            $table->string('tahun', 9)->unique();
            $table->date('tanggal_buka')->nullable();
            $table->date('tanggal_tutup')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 6. mst_bidang_fokus
        Schema::create('mst_bidang_fokus', function (Blueprint $table) {
            $table->increments('id_bidang');
            $table->string('kode_bidang', 20)->unique();
            $table->string('nama_bidang', 200);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // 7. mst_rumpun_ilmu
        Schema::create('mst_rumpun_ilmu', function (Blueprint $table) {
            $table->increments('id_rumpun');
            $table->string('kode_rumpun', 20)->unique();
            $table->string('nama_rumpun', 200);
            $table->unsignedInteger('id_rumpun_induk')->nullable();
            $table->timestamps();
        });

        Schema::table('mst_rumpun_ilmu', function (Blueprint $table) {
            $table->foreign('id_rumpun_induk')->references('id_rumpun')->on('mst_rumpun_ilmu')->onDelete('no action');
        });

        // 8. mst_bidang_strategis
        Schema::create('mst_bidang_strategis', function (Blueprint $table) {
            $table->increments('id_strategis');
            $table->string('nama_strategis', 200);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // 9. mst_jenis_luaran
        Schema::create('mst_jenis_luaran', function (Blueprint $table) {
            $table->increments('id_jenis_luaran');
            $table->string('nama_luaran', 200);
            $table->string('kategori', 10)->default('WAJIB');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        // 10. mst_pengguna
        Schema::create('mst_pengguna', function (Blueprint $table) {
            $table->increments('id_pengguna');
            $table->string('username', 100)->unique();
            $table->string('email', 150)->unique();
            $table->string('password_hash', 255);
            $table->string('role', 20)->default('DOSEN');
            $table->unsignedInteger('id_dosen')->nullable();
            $table->unsignedInteger('id_mahasiswa')->nullable();
            $table->unsignedInteger('id_unit')->nullable();
            $table->string('nama_lengkap', 200);
            $table->string('no_hp', 20)->nullable();
            $table->string('foto', 255)->nullable();
            $table->dateTime('last_login')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('id_dosen')->references('id_dosen')->on('mst_dosen')->onDelete('set null');
            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mst_mahasiswa')->onDelete('set null');
            $table->foreign('id_unit')->references('id_unit')->on('mst_unit_kerja')->onDelete('set null');
        });

        // 11. mst_dokumen_lppm
        Schema::create('mst_dokumen_lppm', function (Blueprint $table) {
            $table->increments('id_dokumen');
            $table->string('judul_dokumen', 255);
            $table->string('kategori', 100)->nullable();
            $table->smallInteger('tahun')->nullable();
            $table->string('file_path', 500)->nullable();
            $table->string('url_eksternal', 500)->nullable();
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('id_pengguna');
            $table->boolean('is_publik')->default(true);
            $table->timestamps();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('mst_pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_dokumen_lppm');
        Schema::table('mst_pengguna', function (Blueprint $table) {
            $table->dropForeign(['id_dosen']);
            $table->dropForeign(['id_mahasiswa']);
            $table->dropForeign(['id_unit']);
        });
        Schema::dropIfExists('mst_pengguna');
        Schema::dropIfExists('mst_jenis_luaran');
        Schema::dropIfExists('mst_bidang_strategis');
        Schema::table('mst_rumpun_ilmu', function (Blueprint $table) {
            $table->dropForeign(['id_rumpun_induk']);
        });
        Schema::dropIfExists('mst_rumpun_ilmu');
        Schema::dropIfExists('mst_bidang_fokus');
        Schema::dropIfExists('mst_tahun_anggaran');
        Schema::dropIfExists('mst_skema');
        Schema::dropIfExists('mst_mahasiswa');
        Schema::dropIfExists('mst_dosen');
        Schema::table('mst_unit_kerja', function (Blueprint $table) {
            $table->dropForeign(['id_unit_induk']);
        });
        Schema::dropIfExists('mst_unit_kerja');
    }
};

