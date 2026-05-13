<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('master_dokumen', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->string('nama_dokumen');
            $table->text('keterangan')->nullable();
            $table->string('file_path');
            $table->enum('kategori', ['TEMPLATE', 'PANDUAN', 'SK', 'LAINNYA'])->default('TEMPLATE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_dokumen');
    }
};
