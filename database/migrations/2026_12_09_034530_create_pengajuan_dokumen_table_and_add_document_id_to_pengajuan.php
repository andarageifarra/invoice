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
        Schema::create('pengajuan_dokumen', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 7);
            $table->unsignedInteger('nomor');
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();

            $table->unique(['periode', 'nomor']);
        });

        Schema::table('pengajuan', function (Blueprint $table) {
            $table->foreignId('pengajuan_dokumen_id')
                ->nullable()
                ->constrained('pengajuan_dokumen')
                ->cascadeOnDelete();
        });

        $periods = DB::table('pengajuan')
            ->select('periode')
            ->distinct()
            ->orderBy('periode')
            ->get();

        foreach ($periods as $period) {
            $now = now();
            $generatedAt = DB::table('pengajuan')
                ->where('periode', $period->periode)
                ->max('generated_at');
            $documentId = DB::table('pengajuan_dokumen')->insertGetId([
                'periode' => $period->periode,
                'nomor' => 1,
                'generated_at' => $generatedAt,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('pengajuan')
                ->where('periode', $period->periode)
                ->update(['pengajuan_dokumen_id' => $documentId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropForeign(['pengajuan_dokumen_id']);
            $table->dropColumn('pengajuan_dokumen_id');
        });

        Schema::dropIfExists('pengajuan_dokumen');
    }
};
