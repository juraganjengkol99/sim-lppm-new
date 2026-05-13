<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Notifikasi
        if (!Schema::hasTable('notifikasi')) {
            Schema::create('notifikasi', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedBigInteger('id_pengguna');
                $table->string('judul', 200);
                $table->text('isi');
                $table->boolean('is_read')->default(false);
                $table->string('url', 500)->nullable();
                $table->timestamps();
            });
        }

        // Tabel Pencairan Dana
        if (!Schema::hasTable('dana_pencairan')) {
            Schema::create('dana_pencairan', function (Blueprint $table) {
                $table->increments('id_pencairan');
                $table->unsignedInteger('id_proposal');
                $table->tinyInteger('termin')->unsigned()->default(1);
                $table->unsignedBigInteger('jumlah');
                $table->date('tanggal');
                $table->unsignedBigInteger('id_operator')->nullable();
                $table->string('keterangan', 500)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dana_pencairan');
        Schema::dropIfExists('notifikasi');
    }
};
