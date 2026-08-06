<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('bookings', 'jumlah_sewa')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->unsignedInteger('jumlah_sewa')->default(1)->after('mobil_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('bookings', 'jumlah_sewa')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('jumlah_sewa');
            });
        }
    }
};
