<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('data_user', function (Blueprint $table) {
            $table->dropForeign(['kode_layanan']);
        });

        Schema::table('data_user', function (Blueprint $table) {
            $table->string('kode_layanan', 50)->nullable()->change();
            $table->string('kategori_layanan', 100)->nullable()->after('kode_layanan');
            $table->string('kecepatan', 50)->nullable()->after('kategori_layanan');

            $table->foreign('kode_layanan')
                ->references('kode_layanan')
                ->on('data_layanan')
                ->restrictOnUpdate()
                ->restrictOnDelete();
        });

        $layananList = DB::table('data_layanan')->get(['kode_layanan', 'kategori_produk', 'nama_layanan']);

        foreach ($layananList as $paket) {
            $kecepatan = trim(str_ireplace($paket->kategori_produk, '', $paket->nama_layanan));

            DB::table('data_user')
                ->where('kode_layanan', $paket->kode_layanan)
                ->update([
                    'kategori_layanan' => $paket->kategori_produk,
                    'kecepatan' => $kecepatan !== '' ? $kecepatan : null,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_user', function (Blueprint $table) {
            $table->dropForeign(['kode_layanan']);
            $table->dropColumn(['kategori_layanan', 'kecepatan']);
        });
    }
};
