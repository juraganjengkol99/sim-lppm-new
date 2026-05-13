<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mst_pengaturan', function (Blueprint $table) {
            $table->increments('id_pengaturan');
            $table->string('nama_aplikasi', 100);
            $table->string('nama_institusi', 200);
            $table->string('email_kontak', 150)->nullable();
            $table->string('no_telp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('logo_aplikasi', 255)->nullable();
            $table->string('favicon', 255)->nullable();
            $table->string('versi_aplikasi', 20)->default('1.0');
            $table->text('footer_text')->nullable();
            $table->string('warna_primer', 20)->default('#1e40af');
            $table->string('warna_sekunder', 20)->default('#3b82f6');
            $table->string('warna_aksen', 20)->default('#f59e0b');
            $table->string('warna_sidebar', 20)->default('#ffffff');
            $table->timestamps();
        });

        // Seed default values
        DB::table('mst_pengaturan')->insert([
            'nama_aplikasi' => 'SIM LPPM',
            'nama_institusi' => 'Universitas Horizon',
            'email_kontak' => 'lppm@horizon.ac.id',
            'versi_aplikasi' => '1.0',
            'footer_text' => '&copy; ' . date('Y') . ' <a href="#" class="text-decoration-none text-primary">Universitas Horizon</a> &mdash; LPPM',
            'warna_primer' => '#1e40af',
            'warna_sekunder' => '#3b82f6',
            'warna_aksen' => '#f59e0b',
            'warna_sidebar' => '#ffffff',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_pengaturan');
    }
};
