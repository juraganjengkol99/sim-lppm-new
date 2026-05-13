<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 22. reviewer_sk
        Schema::create('reviewer_sk', function (Blueprint $table) {
            $table->increments('id_sk');
            $table->string('nomor_sk', 100);
            $table->string('judul_sk', 300);
            $table->date('tanggal_sk');
            $table->string('file_sk_path', 500)->nullable();
            $table->unsignedInteger('id_tahun');
            $table->unsignedInteger('id_operator');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_tahun')->references('id_tahun')->on('mst_tahun_anggaran');
            $table->foreign('id_operator')->references('id_pengguna')->on('mst_pengguna');
        });

        // 23. reviewer_penugasan
        Schema::create('reviewer_penugasan', function (Blueprint $table) {
            $table->increments('id_penugasan');
            $table->unsignedInteger('id_proposal');
            $table->unsignedInteger('id_reviewer');
            $table->unsignedInteger('id_sk');
            $table->unsignedInteger('id_operator');
            $table->date('tanggal_tugas');
            $table->date('batas_review')->nullable();
            $table->string('status', 10)->default('BELUM');
            $table->boolean('notif_terkirim')->default(false);
            $table->timestamps();

            $table->unique(['id_proposal', 'id_reviewer']);
            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
            $table->foreign('id_reviewer')->references('id_dosen')->on('mst_dosen');
            $table->foreign('id_sk')->references('id_sk')->on('reviewer_sk');
            $table->foreign('id_operator')->references('id_pengguna')->on('mst_pengguna');
        });

        // 24. reviewer_identitas_proposal
        Schema::create('reviewer_identitas_proposal', function (Blueprint $table) {
            $table->increments('id_id_prop');
            $table->unsignedInteger('id_penugasan')->unique();
            $table->string('judul_dicatat', 500)->nullable();
            $table->string('nama_ketua', 200)->nullable();
            $table->string('skema_dicatat', 200)->nullable();
            $table->smallInteger('tahun_dicatat')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_penugasan')->references('id_penugasan')->on('reviewer_penugasan');
        });

        // 25. reviewer_form_penilaian
        Schema::create('reviewer_form_penilaian', function (Blueprint $table) {
            $table->increments('id_penilaian');
            $table->unsignedInteger('id_penugasan')->unique();
            $table->tinyInteger('kebaruan_kontribusi_ilmiah')->unsigned()->nullable();
            $table->tinyInteger('kesesuaian_roadmap_prodi')->unsigned()->nullable();
            $table->tinyInteger('rumusan_masalah_tujuan')->unsigned()->nullable();
            $table->tinyInteger('tinjauan_pustaka_state_of_art')->unsigned()->nullable();
            $table->tinyInteger('metode_penelitian')->unsigned()->nullable();
            $table->tinyInteger('kelayakan')->unsigned()->nullable();
            $table->tinyInteger('luaran_penelitian')->unsigned()->nullable();
            $table->tinyInteger('rab')->unsigned()->nullable();
            $table->tinyInteger('dampak_penelitian')->unsigned()->nullable();
            $table->string('rekomendasi', 20)->nullable();
            $table->text('note_reviewer')->nullable();
            $table->tinyInteger('total_skor')->unsigned()->nullable();
            $table->dateTime('tanggal_review')->nullable();
            $table->timestamps();

            $table->foreign('id_penugasan')->references('id_penugasan')->on('reviewer_penugasan');
        });

        // 26. penelitian_log_status
        Schema::create('penelitian_log_status', function (Blueprint $table) {
            $table->increments('id_log');
            $table->unsignedInteger('id_proposal');
            $table->string('status_lama', 50)->nullable();
            $table->string('status_baru', 50);
            $table->unsignedInteger('id_pengguna')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
            $table->foreign('id_pengguna')->references('id_pengguna')->on('mst_pengguna')->onDelete('set null');
        });

        // 27. notifikasi
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->increments('id_notif');
            $table->unsignedInteger('id_pengguna');
            $table->string('judul', 255);
            $table->text('pesan');
            $table->string('jenis', 20)->default('UMUM');
            $table->unsignedInteger('id_referensi')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('mst_pengguna');
        });

        // 28. penelitian_catatan_harian
        Schema::create('penelitian_catatan_harian', function (Blueprint $table) {
            $table->increments('id_catatan');
            $table->unsignedInteger('id_proposal');
            $table->unsignedInteger('id_pengguna');
            $table->date('tanggal_kegiatan');
            $table->text('uraian_kegiatan');
            $table->decimal('persentase_kemajuan', 5, 2)->default(0.00);
            $table->text('ketercapaian')->nullable();
            $table->tinyInteger('total_berkas_upload')->unsigned()->default(0);
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
            $table->foreign('id_pengguna')->references('id_pengguna')->on('mst_pengguna');
        });

        // 29. penelitian_catatan_harian_berkas
        Schema::create('penelitian_catatan_harian_berkas', function (Blueprint $table) {
            $table->increments('id_berkas');
            $table->unsignedInteger('id_catatan');
            $table->string('nama_berkas', 255);
            $table->string('file_path', 500);
            $table->unsignedInteger('ukuran_file')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_catatan')->references('id_catatan')->on('penelitian_catatan_harian');
        });

        // 30. penelitian_laporan_kemajuan
        Schema::create('penelitian_laporan_kemajuan', function (Blueprint $table) {
            $table->increments('id_lapkemajuan');
            $table->unsignedInteger('id_proposal');
            $table->tinyInteger('tahun_ke')->unsigned()->default(1);
            $table->text('ringkasan')->nullable();
            $table->string('keyword', 500)->nullable();
            $table->decimal('persentase_dana_terserap', 5, 2)->nullable()->default(0.00);
            $table->string('status', 15)->default('DRAFT');
            $table->dateTime('tanggal_submit')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
        });

        // 31. lapkem_bukti_pengeluaran
        Schema::create('lapkem_bukti_pengeluaran', function (Blueprint $table) {
            $table->increments('id_bukti');
            $table->unsignedInteger('id_lapkemajuan');
            $table->string('deskripsi', 300);
            $table->unsignedBigInteger('jumlah')->default(0);
            $table->date('tanggal')->nullable();
            $table->string('file_path', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_lapkemajuan')->references('id_lapkemajuan')->on('penelitian_laporan_kemajuan');
        });

        // 32. lapkem_luaran_wajib
        Schema::create('lapkem_luaran_wajib', function (Blueprint $table) {
            $table->increments('id_luaran');
            $table->unsignedInteger('id_lapkemajuan');
            $table->string('status_artikel', 15)->default('DRAFT');
            $table->string('status_penulis', 15)->nullable();
            $table->string('nama_jurnal', 300)->nullable();
            $table->string('eissn', 30)->nullable();
            $table->string('lembaga_indeks', 200)->nullable();
            $table->string('url_jurnal', 500)->nullable();
            $table->string('judul_artikel', 500)->nullable();
            $table->string('file_dokumen', 500)->nullable();
            $table->string('file_naskah', 500)->nullable();
            $table->string('file_bukti_submit', 500)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_lapkemajuan')->references('id_lapkemajuan')->on('penelitian_laporan_kemajuan');
        });

        // 33. penelitian_laporan_akhir
        Schema::create('penelitian_laporan_akhir', function (Blueprint $table) {
            $table->increments('id_lapakhir');
            $table->unsignedInteger('id_proposal');
            $table->tinyInteger('tahun_ke')->unsigned()->default(1);
            $table->text('ringkasan')->nullable();
            $table->string('keyword', 500)->nullable();
            $table->decimal('persentase_dana_terserap', 5, 2)->nullable()->default(0.00);
            $table->string('file_substansi', 500)->nullable();
            $table->string('file_poster', 500)->nullable();
            $table->string('url_video_profile', 500)->nullable();
            $table->string('status', 15)->default('DRAFT');
            $table->dateTime('tanggal_submit')->nullable();
            $table->timestamps();

            $table->foreign('id_proposal')->references('id_proposal')->on('penelitian_proposal');
        });

        // 34. lapakhir_bukti_pengeluaran
        Schema::create('lapakhir_bukti_pengeluaran', function (Blueprint $table) {
            $table->increments('id_bukti');
            $table->unsignedInteger('id_lapakhir');
            $table->string('deskripsi', 300);
            $table->unsignedBigInteger('jumlah')->default(0);
            $table->date('tanggal')->nullable();
            $table->string('file_path', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_lapakhir')->references('id_lapakhir')->on('penelitian_laporan_akhir');
        });

        // 35. lapakhir_luaran_wajib
        Schema::create('lapakhir_luaran_wajib', function (Blueprint $table) {
            $table->increments('id_luaran');
            $table->unsignedInteger('id_lapakhir');
            $table->string('status_artikel', 15)->default('DRAFT');
            $table->string('status_penulis', 15)->nullable();
            $table->string('nama_jurnal', 300)->nullable();
            $table->string('eissn', 30)->nullable();
            $table->string('lembaga_indeks', 200)->nullable();
            $table->string('url_jurnal', 500)->nullable();
            $table->string('judul_artikel', 500)->nullable();
            $table->string('file_dokumen', 500)->nullable();
            $table->string('file_naskah', 500)->nullable();
            $table->string('file_bukti_submit', 500)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_lapakhir')->references('id_lapakhir')->on('penelitian_laporan_akhir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapakhir_luaran_wajib');
        Schema::dropIfExists('lapakhir_bukti_pengeluaran');
        Schema::dropIfExists('penelitian_laporan_akhir');
        Schema::dropIfExists('lapkem_luaran_wajib');
        Schema::dropIfExists('lapkem_bukti_pengeluaran');
        Schema::dropIfExists('penelitian_laporan_kemajuan');
        Schema::dropIfExists('penelitian_catatan_harian_berkas');
        Schema::dropIfExists('penelitian_catatan_harian');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('penelitian_log_status');
        Schema::dropIfExists('reviewer_form_penilaian');
        Schema::dropIfExists('reviewer_identitas_proposal');
        Schema::dropIfExists('reviewer_penugasan');
        Schema::dropIfExists('reviewer_sk');
    }
};

