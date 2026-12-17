
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tindakan_perbaikan', function (Blueprint $table) {
            $table->date('tanggal_selesai_simulasi')
                ->nullable()
                ->after('tanggal_target_selesai');
        });
    }

    public function down(): void
    {
        Schema::table('tindakan_perbaikan', function (Blueprint $table) {
            $table->dropColumn('tanggal_selesai_simulasi');
        });
    }
};
