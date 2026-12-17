
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan foto pada laporan kerusakan
        if (!Schema::hasColumn('laporan_kerusakan', 'foto_kerusakan')) {
            Schema::table('laporan_kerusakan', function (Blueprint $table) {
                $table->string('foto_kerusakan', 255)
                    ->nullable()
                    ->after('gejala');
            });
        }

        // Menambahkan target penyelesaian tugas teknisi
        if (!Schema::hasColumn('tindakan_perbaikan', 'tanggal_target_selesai')) {
            Schema::table('tindakan_perbaikan', function (Blueprint $table) {
                $table->date('tanggal_target_selesai')
                    ->nullable()
                    ->after('tanggal_tindakan_simulasi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('laporan_kerusakan', 'foto_kerusakan')) {
            Schema::table('laporan_kerusakan', function (Blueprint $table) {
                $table->dropColumn('foto_kerusakan');
            });
        }

        if (Schema::hasColumn('tindakan_perbaikan', 'tanggal_target_selesai')) {
            Schema::table('tindakan_perbaikan', function (Blueprint $table) {
                $table->dropColumn('tanggal_target_selesai');
            });
        }
    }
};
