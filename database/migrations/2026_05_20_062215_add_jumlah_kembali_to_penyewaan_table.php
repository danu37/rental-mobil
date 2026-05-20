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
        Schema::table('penyewaan', function (Blueprint $table) {
            if (!Schema::hasColumn('penyewaan', 'jumlah_kembali')) {
                $table->integer('jumlah_kembali')->default(0)->after('jumlah_sewa');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penyewaan', function (Blueprint $table) {
            if (Schema::hasColumn('penyewaan', 'jumlah_kembali')) {
                $table->dropColumn('jumlah_kembali');
            }
        });
    }
};
