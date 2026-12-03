<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_layanan', function (Blueprint $table) {
            $table->string('kode_layanan', 50)->primary();
            $table->string('kategori_produk', 100);
            $table->string('nama_layanan', 150);
            $table->decimal('harga_total', 15, 2)->default(0);
            $table->decimal('dpp', 15, 2)->default(0);
            $table->decimal('ppn', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_layanan');
    }
};
