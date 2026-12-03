<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_user', function (Blueprint $table) {
            $table->string('blok', 50)->nullable()->after('nama_pelanggan');
            $table->string('alamat', 255)->nullable()->after('blok');
            $table->string('email', 150)->nullable()->after('no_kontak');
            $table->string('no_tagihan', 50)->nullable()->unique()->after('email');
            $table->date('tgl_tagihan')->nullable()->after('no_tagihan');
            $table->date('tgl_jatuh_tempo')->nullable()->after('tgl_tagihan');
            $table->string('deskripsi_layanan', 255)->nullable()->after('tgl_jatuh_tempo');
            $table->decimal('nilai', 15, 2)->nullable()->after('deskripsi_layanan');
            $table->decimal('ppn', 15, 2)->nullable()->after('nilai');
            $table->decimal('harga_sat', 15, 2)->nullable()->after('ppn');
            $table->string('terbilang', 255)->nullable()->after('harga_sat');
        });
    }

    public function down(): void
    {
        Schema::table('data_user', function (Blueprint $table) {
            $table->dropUnique(['no_tagihan']);
            $table->dropColumn([
                'blok',
                'alamat',
                'email',
                'no_tagihan',
                'tgl_tagihan',
                'tgl_jatuh_tempo',
                'deskripsi_layanan',
                'nilai',
                'ppn',
                'harga_sat',
                'terbilang',
            ]);
        });
    }
};
