<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel ini sempat dibuat manual dengan foreign key ke tabel default
        // Laravel (users). Perbaiki constraint-nya bila tabel sudah ada.
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->foreign('user_id')->references('id_user')->on('user')->cascadeOnDelete();
                $table->foreign('mobil_id')->references('id_mobil')->on('mobil')->cascadeOnDelete();
            });

            return;
        }

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            // Aplikasi menggunakan tabel dan primary key custom untuk user/mobil.
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('mobil_id');
            $table->foreign('user_id')->references('id_user')->on('user')->cascadeOnDelete();
            $table->foreign('mobil_id')->references('id_mobil')->on('mobil')->cascadeOnDelete();
            $table->string('kode_booking')->unique();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->decimal('total_harga', 12, 2);
            $table->enum('status', ['pending', 'dikonfirmasi', 'berlangsung', 'selesai', 'dibatalkan'])
                  ->default('pending');
            $table->string('bukti_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
