<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dana_pencairan', function (Blueprint $col) {
            $col->string('file_bukti')->nullable()->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('dana_pencairan', function (Blueprint $col) {
            $col->dropColumn('file_bukti');
        });
    }
};
