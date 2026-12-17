
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tindakan_perbaikan', 'tanggal_selesai')) {
            Schema::table('tindakan_perbaikan', function (Blueprint $table) {
                $table->date('tanggal_selesai')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tindakan_perbaikan', 'tanggal_selesai')) {
            Schema::table('tindakan_perbaikan', function (Blueprint $table) {
                $table->dropColumn('tanggal_selesai');
            });
        }
    }
};
