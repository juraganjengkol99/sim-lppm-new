<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 12. penelitian_proposal
        Schema::create('penelitian_proposal', function (Blueprint $table) {
            $table->increments('id_proposal');
            $table->string('kode_proposal', 50)->unique();
            $table->string('judul', 500);
            $table->unsignedInteger('id_skema');
            $table->unsignedInteger('id_tahun');
            $table->unsignedInteger('id_bidang_fokus');
            $table->unsignedInteger('id_rumpun_ilmu');
            $table->string('kelompok_skema', 100)->nullable();
            $table->string('ruang_lingkup', 20)->default('NASIONAL');
            $table->smallInteger('tahun_usulan');
            $table->smallInteger('tahun_pelaksanaan');
            $table->tinyInteger('lama_kegiatan')->unsigned();
            $table->string('tema_penelitian', 300)->nullable();
            $table->string('topik_penelitian', 300)->nullable();
            $table->tinyInteger('target_tkt')->unsigned()->nullable();
            $table->unsignedInteger('id_ketua');
            $table->string('sinta_id_ketua', 50)->nullable();
            $table->decimal('sinta_score_3yr_ketua', 10, 2)->nullable();
            $table->decimal('sinta_score_overall_ketua', 10, 2)->nullable();
            $table->unsignedInteger('h_index_ketua')->nullable();
            $table->string('status', 20)->default('DRAFT');
            $table->dateTime('tanggal_submit')->nullable();
            $table->date('tanggal_didanai')->nullable();
            $table->string('sk_path', 500)->nullable();
            $table->text('keterangan_status')->nullable();
            $table->timestamps();

            $table->foreign('id_skema')->references('id_skema')->on('mst_skema');
            $table->foreign('id_tahun')->references('id_tahun')->on('mst_tahun_anggaran');
            $table->foreign('id_bidang_fokus')->references('id_bidang')->on('mst_bidang_fokus');
            $table->foreign('id_rumpun_ilmu')->references('id_rumpun')->on('mst_rumpun_ilmu');
            $table->foreign('id_ketua')->references('id_dosen')->on('mst_dosen');
        });

        // 13. penelitian_dana_diusulkan
        Schema::create('penelitian_dana_diusulkan', function (Blueprint $table) {
            $table->increments('id_dana');
            $table->unsignedInteger('id_proposal');
            $table->tinyInteger('tahun_ke')->unsigned()->default(1);
            $table->unsignedBigInteger('total_dana')->default(0);
            $table->unsignedBigInteger('dana_disetujui')->nullable()->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
        });

        // 14. penelitian_rab
        Schema::create('penelitian_rab', function (Blueprint $table) {
            $table->increments('id_rab');
            $table->unsignedInteger('id_proposal');
            $table->tinyInteger('tahun_ke')->unsigned()->default(1);
            $table->string('kelompok', 100);
            $table->string('komponen', 200);
            $table->string('item', 300);
            $table->string('satuan', 50);
            $table->unsignedBigInteger('harga_satuan')->default(0);
            $table->decimal('volume', 10, 2)->default(1);
            $table->unsignedBigInteger('total')->default(0);
            $table->smallInteger('urutan')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
        });

        // 15. penelitian_anggota_dosen
        Schema::create('penelitian_anggota_dosen', function (Blueprint $table) {
            $table->increments('id_anggota');
            $table->unsignedInteger('id_proposal');
            $table->unsignedInteger('id_dosen');
            $table->string('peran', 10)->default('ANGGOTA');
            $table->tinyInteger('urutan')->unsigned()->default(1);
            $table->text('tugas')->nullable();
            $table->timestamps();

            $table->unique(['id_proposal', 'id_dosen']);
            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
            $table->foreign('id_dosen')->references('id_dosen')->on('mst_dosen');
        });

        // 16. penelitian_anggota_non_dosen
        Schema::create('penelitian_anggota_non_dosen', function (Blueprint $table) {
            $table->increments('id_anggota');
            $table->unsignedInteger('id_proposal');
            $table->string('jenis', 10)->default('MAHASISWA');
            $table->unsignedInteger('id_mahasiswa')->nullable();
            $table->string('nama_lengkap', 200);
            $table->string('nim_nik', 30)->nullable();
            $table->unsignedInteger('id_unit')->nullable();
            $table->string('email', 150)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('peran', 100)->nullable();
            $table->text('tugas')->nullable();
            $table->tinyInteger('urutan')->unsigned()->default(1);
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
            $table->foreign('id_mahasiswa')->references('id_mahasiswa')->on('mst_mahasiswa')->onDelete('set null');
            $table->foreign('id_unit')->references('id_unit')->on('mst_unit_kerja')->onDelete('set null');
        });

        // 17. penelitian_kelompok_riset
        Schema::create('penelitian_kelompok_riset', function (Blueprint $table) {
            $table->increments('id_klp_riset');
            $table->unsignedInteger('id_proposal')->unique();
            $table->string('nama_kelompok', 200);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
        });

        // 18. penelitian_kelompok_luaran
        Schema::create('penelitian_kelompok_luaran', function (Blueprint $table) {
            $table->increments('id_klp_luaran');
            $table->unsignedInteger('id_proposal');
            $table->unsignedInteger('id_jenis_luaran');
            $table->string('target', 300);
            $table->tinyInteger('tahun_ke')->unsigned()->default(1);
            $table->text('keterangan')->nullable();
            $table->unsignedInteger('id_bidang_strategis')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
            $table->foreign('id_jenis_luaran')->references('id_jenis_luaran')->on('mst_jenis_luaran');
            $table->foreign('id_bidang_strategis')->references('id_strategis')->on('mst_bidang_strategis')->onDelete('set null');
        });

        // 19. penelitian_substansi
        Schema::create('penelitian_substansi', function (Blueprint $table) {
            $table->increments('id_substansi');
            $table->unsignedInteger('id_proposal')->unique();
            $table->text('rumusan_masalah')->nullable();
            $table->text('uraian_kegiatan')->nullable();
            $table->text('tujuan_penelitian')->nullable();
            $table->text('tinjauan_pustaka')->nullable();
            $table->text('state_of_art')->nullable();
            $table->text('metode_penelitian')->nullable();
            $table->text('kelayakan')->nullable();
            $table->text('dampak_penelitian')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
        });

        // 20. penelitian_dokumen_pendukung
        Schema::create('penelitian_dokumen_pendukung', function (Blueprint $table) {
            $table->increments('id_dok_pendukung');
            $table->unsignedInteger('id_proposal');
            $table->string('jenis_dokumen', 100);
            $table->string('url_artikel', 500)->nullable();
            $table->string('nama_jurnal', 300)->nullable();
            $table->string('file_path', 500)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
        });

        // 21. penelitian_mitra
        Schema::create('penelitian_mitra', function (Blueprint $table) {
            $table->increments('id_mitra');
            $table->unsignedInteger('id_proposal');
            $table->string('nama_mitra', 200);
            $table->string('institusi', 200);
            $table->text('alamat_institusi')->nullable();
            $table->string('surel', 150)->nullable();
            $table->string('surat_kesanggupan_path', 500)->nullable();
            $table->unsignedBigInteger('dana_kontribusi')->nullable()->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penelitian_mitra');
        Schema::dropIfExists('penelitian_dokumen_pendukung');
        Schema::dropIfExists('penelitian_substansi');
        Schema::dropIfExists('penelitian_kelompok_luaran');
        Schema::dropIfExists('penelitian_kelompok_riset');
        Schema::dropIfExists('penelitian_anggota_non_dosen');
        Schema::dropIfExists('penelitian_anggota_dosen');
        Schema::dropIfExists('penelitian_rab');
        Schema::dropIfExists('penelitian_dana_diusulkan');
        Schema::dropIfExists('penelitian_proposal');
    }
};

