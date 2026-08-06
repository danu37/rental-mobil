<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('penyewaan', 'booking_id')) {
            Schema::table('penyewaan', function (Blueprint $table) {
                $table->unsignedBigInteger('booking_id')->nullable()->after('id_mobil');
                $table->foreign('booking_id')->references('id')->on('bookings')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('penyewaan', 'booking_id')) {
            Schema::table('penyewaan', function (Blueprint $table) {
                $table->dropForeign(['booking_id']);
                $table->dropColumn('booking_id');
            });
        }
    }
};
