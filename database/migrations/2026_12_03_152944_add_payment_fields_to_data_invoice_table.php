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
        Schema::table('data_invoice', function (Blueprint $table) {
            $table->enum('status_pembayaran', ['belum_lunas', 'lunas'])
                ->default('belum_lunas')
                ->after('terbilang');
            $table->timestamp('tgl_bayar')->nullable()->after('status_pembayaran');
            $table->string('catatan_pembayaran', 255)->nullable()->after('tgl_bayar');

            $table->index('status_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_invoice', function (Blueprint $table) {
            $table->dropIndex(['status_pembayaran']);
            $table->dropColumn(['status_pembayaran', 'tgl_bayar', 'catatan_pembayaran']);
        });
    }
};
