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
        Schema::create('stored_files', function (Blueprint $table) {
            $table->id();
            $table->string('path', 255)->unique();
            $table->unsignedBigInteger('size');
            $table->string('mime_type', 128)->nullable();
            $table->unsignedBigInteger('last_modified');
            $table->string('visibility', 32)->default('public');
            $table->string('type', 16)->default('file'); // 'file' or 'dir'
            $table->timestamps();
        });

        // Use raw query to add LONGBLOB column for 'contents'
        // This is because Blueprint's binary column in MariaDB might map to BLOB (64KB),
        // but we need LONGBLOB (up to 4GB) to store any type/size of files.
        \DB::statement('ALTER TABLE stored_files ADD contents LONGBLOB NULL AFTER path');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stored_files');
    }
};
