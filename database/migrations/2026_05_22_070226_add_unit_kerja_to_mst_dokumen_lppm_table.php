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
        Schema::table('mst_dokumen_lppm', function (Blueprint $table) {
            $table->unsignedInteger('id_fakultas')->nullable()->after('deskripsi');
            $table->unsignedInteger('id_prodi')->nullable()->after('id_fakultas');

            $table->foreign('id_fakultas')->references('id_unit')->on('mst_unit_kerja')->onDelete('no action');
            $table->foreign('id_prodi')->references('id_unit')->on('mst_unit_kerja')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mst_dokumen_lppm', function (Blueprint $table) {
            $table->dropForeign(['id_fakultas']);
            $table->dropForeign(['id_prodi']);
            $table->dropColumn(['id_fakultas', 'id_prodi']);
        });
    }
};
