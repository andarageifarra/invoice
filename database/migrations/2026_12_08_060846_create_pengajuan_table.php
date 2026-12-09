<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 7)->index();
            $table->unsignedTinyInteger('minggu');
            $table->string('nama_item', 150);
            $table->decimal('nominal', 15, 2)->default(0);
            $table->enum('status', ['diajukan', 'disetujui', 'dibayar'])->default('diajukan');
            $table->date('tgl_jatuh_tempo')->nullable();
            $table->date('tgl_bayar')->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->boolean('is_rutin')->default(false);
            $table->timestamps();

            $table->index(['periode', 'minggu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
    }
};
