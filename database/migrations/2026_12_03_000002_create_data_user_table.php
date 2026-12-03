<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_user', function (Blueprint $table) {
            $table->string('id_user', 50)->primary();
            $table->string('kode_layanan', 50);
            $table->enum('proyeksi_area', ['Celeste', 'Cijambe', 'Retail']);
            $table->string('nama_pelanggan', 150);
            $table->string('blok_alamat', 255);
            $table->string('no_kontak', 25);
            $table->decimal('harga_khusus', 15, 2)->nullable();
            $table->enum('status_user', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();

            $table->foreign('kode_layanan')
                ->references('kode_layanan')
                ->on('data_layanan')
                ->restrictOnUpdate()
                ->restrictOnDelete();

            $table->index('proyeksi_area');
            $table->index('status_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_user');
    }
};
