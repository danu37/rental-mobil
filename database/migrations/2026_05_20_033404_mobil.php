<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobil', function (Blueprint $table) {
            $table->id('id_mobil');
            $table->string('nama_mobil', 100);
            $table->integer('jumlah')->default(0);
            $table->enum('kondisi', ['Baik', 'Rusak', 'Perawatan'])->default('Baik');
            $table->integer('harga_sewa');         // harga per hari (Rupiah)
            $table->timestamps();
        });

        // Seed: data mobil contoh
        DB::table('mobil')->insert([
            [
                'nama_mobil' => 'Toyota Avanza',
                'jumlah'     => 3,
                'kondisi'    => 'Baik',
                'harga_sewa' => 350000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mobil' => 'Mitsubishi Xpander',
                'jumlah'     => 2,
                'kondisi'    => 'Baik',
                'harga_sewa' => 450000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mobil' => 'Toyota Innova',
                'jumlah'     => 0,
                'kondisi'    => 'Perawatan',
                'harga_sewa' => 500000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mobil' => 'Honda Brio',
                'jumlah'     => 4,
                'kondisi'    => 'Baik',
                'harga_sewa' => 280000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mobil' => 'Suzuki Ertiga',
                'jumlah'     => 1,
                'kondisi'    => 'Baik',
                'harga_sewa' => 380000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};