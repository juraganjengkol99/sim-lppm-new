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
        // 1. Berita
        Schema::create('mst_berita', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->string('slug', 255)->unique();
            $table->longText('konten');
            $table->string('thumbnail', 255)->nullable();
            $table->boolean('is_publish')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id_pengguna')->on('mst_pengguna')->onDelete('set null');
        });

        // 2. Pengumuman
        Schema::create('mst_pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 100)->nullable();
            $table->string('judul', 255);
            $table->string('slug', 255)->unique();
            $table->longText('konten');
            $table->string('file_lampiran', 255)->nullable();
            $table->boolean('is_publish')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id_pengguna')->on('mst_pengguna')->onDelete('set null');
        });

        // 3. Carousel Landing Page
        Schema::create('mst_landing_carousel', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->nullable();
            $table->string('subtitle', 255)->nullable();
            $table->string('image_path', 255);
            $table->string('button_text', 100)->nullable();
            $table->string('button_link', 255)->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Fitur Unggulan
        Schema::create('mst_fitur_unggulan', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 100)->nullable();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. Tambah kolom ke mst_pengaturan
        Schema::table('mst_pengaturan', function (Blueprint $table) {
            $table->string('bg_landing_page', 255)->nullable()->after('warna_sidebar');
            $table->string('video_url', 500)->nullable()->after('bg_landing_page');
        });
    }

    public function down(): void
    {
        Schema::table('mst_pengaturan', function (Blueprint $table) {
            $table->dropColumn(['bg_landing_page', 'video_url']);
        });

        Schema::dropIfExists('mst_fitur_unggulan');
        Schema::dropIfExists('mst_landing_carousel');
        Schema::dropIfExists('mst_pengumuman');
        Schema::dropIfExists('mst_berita');
    }
};
