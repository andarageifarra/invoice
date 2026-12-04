<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_user_items', function (Blueprint $table) {
            $table->id();
            $table->string('id_user', 50);
            $table->string('kategori_layanan', 100)->nullable();
            $table->string('kecepatan', 50)->nullable();
            $table->string('deskripsi_layanan', 255);
            $table->unsignedInteger('kuantiti')->default(1);
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('data_user')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->index(['id_user', 'sort_order']);
        });

        Schema::create('data_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_invoice');
            $table->string('kategori_layanan', 100)->nullable();
            $table->string('kecepatan', 50)->nullable();
            $table->string('deskripsi_layanan', 255);
            $table->unsignedInteger('kuantiti')->default(1);
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('id_invoice')
                ->references('id_invoice')
                ->on('data_invoice')
                ->cascadeOnDelete();

            $table->index(['id_invoice', 'sort_order']);
        });

        $users = DB::table('data_user')->get();

        foreach ($users as $user) {
            $deskripsi = trim((string) ($user->deskripsi_layanan ?? ''));

            if ($deskripsi === '') {
                continue;
            }

            $hargaSatuan = (float) ($user->harga_sat ?? 0);

            DB::table('data_user_items')->insert([
                'id_user' => $user->id_user,
                'kategori_layanan' => $user->kategori_layanan,
                'kecepatan' => $user->kecepatan,
                'deskripsi_layanan' => $deskripsi,
                'kuantiti' => 1,
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $hargaSatuan,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $invoices = DB::table('data_invoice')->get();

        foreach ($invoices as $invoice) {
            $deskripsi = trim((string) ($invoice->deskripsi_layanan ?? ''));

            if ($deskripsi === '') {
                continue;
            }

            $hargaSatuan = (float) ($invoice->harga_sat ?? 0);

            DB::table('data_invoice_items')->insert([
                'id_invoice' => $invoice->id_invoice,
                'kategori_layanan' => null,
                'kecepatan' => null,
                'deskripsi_layanan' => $deskripsi,
                'kuantiti' => 1,
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $hargaSatuan,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('data_invoice_items');
        Schema::dropIfExists('data_user_items');
    }
};
