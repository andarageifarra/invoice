<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_invoice', function (Blueprint $table) {
            $table->id('id_invoice');
            $table->string('id_user', 50);
            $table->string('periode', 7);
            $table->string('no_tagihan', 50)->unique();
            $table->date('tgl_tagihan');
            $table->date('tgl_jatuh_tempo');
            $table->string('deskripsi_layanan', 255);
            $table->decimal('nilai', 15, 2)->default(0);
            $table->decimal('ppn', 15, 2)->default(0);
            $table->decimal('harga_sat', 15, 2)->default(0);
            $table->string('terbilang', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('data_user')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unique(['id_user', 'periode']);
            $table->index('periode');
        });

        $users = DB::table('data_user')
            ->whereNotNull('no_tagihan')
            ->whereNotNull('tgl_tagihan')
            ->get();

        foreach ($users as $user) {
            $periode = Carbon::parse($user->tgl_tagihan)->format('Y-m');

            DB::table('data_invoice')->updateOrInsert(
                [
                    'id_user' => $user->id_user,
                    'periode' => $periode,
                ],
                [
                    'no_tagihan' => $user->no_tagihan,
                    'tgl_tagihan' => $user->tgl_tagihan,
                    'tgl_jatuh_tempo' => $user->tgl_jatuh_tempo ?? $user->tgl_tagihan,
                    'deskripsi_layanan' => $user->deskripsi_layanan ?: 'Layanan Internet',
                    'nilai' => $user->nilai ?? 0,
                    'ppn' => $user->ppn ?? 0,
                    'harga_sat' => $user->harga_sat ?? 0,
                    'terbilang' => $user->terbilang,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('data_invoice');
    }
};
