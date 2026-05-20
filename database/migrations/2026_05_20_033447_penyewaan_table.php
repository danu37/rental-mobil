<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id('id_sewa');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_mobil');
            $table->integer('jumlah_sewa');
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali_rencana');   // rencana kembali
            $table->date('tanggal_kembali_aktual')->nullable(); // aktual kembali (null = belum kembali)
            $table->enum('status', ['aktif', 'selesai', 'terlambat'])->default('aktif');
            $table->integer('denda')->default(0);      // total denda (Rupiah)
            $table->timestamps();

            // Foreign key
            $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');
            $table->foreign('id_mobil')->references('id_mobil')->on('mobil')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};