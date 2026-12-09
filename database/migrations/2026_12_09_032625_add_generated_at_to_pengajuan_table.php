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
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->timestamp('generated_at')->nullable();
        });

        $generatedPeriods = DB::table('pengajuan')
            ->where('is_rutin', true)
            ->distinct()
            ->pluck('periode');

        foreach ($generatedPeriods as $periode) {
            DB::table('pengajuan')
                ->where('periode', $periode)
                ->update(['generated_at' => now()]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropColumn('generated_at');
        });
    }
};
