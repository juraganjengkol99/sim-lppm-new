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
        Schema::table('mst_pengaturan', function (Blueprint $table) {
            $table->string('mail_host', 150)->nullable()->after('warna_sidebar');
            $table->integer('mail_port')->nullable()->after('mail_host');
            $table->string('mail_username', 150)->nullable()->after('mail_port');
            $table->string('mail_password', 255)->nullable()->after('mail_username');
            $table->string('mail_encryption', 20)->nullable()->after('mail_password');
            $table->string('mail_from_address', 150)->nullable()->after('mail_encryption');
            $table->string('mail_from_name', 150)->nullable()->after('mail_from_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mst_pengaturan', function (Blueprint $table) {
            $table->dropColumn([
                'mail_host',
                'mail_port',
                'mail_username',
                'mail_password',
                'mail_encryption',
                'mail_from_address',
                'mail_from_name',
            ]);
        });
    }
};
