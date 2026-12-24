<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Status pulang dipisah dari kolom `status` (yang menyimpan status MASUK:
     * hadir/terlambat) supaya absen pulang tidak menimpa status kedatangan.
     * Nilai: 'tepat_waktu' atau 'pulang_cepat' (pulang sebelum jam pulang kantor).
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('status_pulang')->nullable()->after('waktu_pulang');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('status_pulang');
        });
    }
};
