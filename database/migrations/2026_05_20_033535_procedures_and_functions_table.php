<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── Hapus dulu kalau sudah ada ──────────────────────────────
        DB::unprepared('DROP PROCEDURE IF EXISTS sewa_mobil');
        DB::unprepared('DROP PROCEDURE IF EXISTS kembalikan_mobil');
        DB::unprepared('DROP FUNCTION  IF EXISTS status_mobil');
        DB::unprepared('DROP FUNCTION  IF EXISTS hitung_denda');

        // ── PROCEDURE: sewa_mobil ────────────────────────────────────
        // Menyimpan data penyewaan + mengurangi stok mobil secara atomik
        DB::unprepared('
            CREATE PROCEDURE sewa_mobil(
                IN p_id_user              INT,
                IN p_id_mobil             INT,
                IN p_jumlah               INT,
                IN p_tanggal_sewa         DATE,
                IN p_tanggal_kembali      DATE
            )
            BEGIN
                DECLARE stok_sekarang INT DEFAULT 0;

                -- Cek stok dengan SELECT ... FOR UPDATE (kunci baris)
                SELECT jumlah INTO stok_sekarang
                FROM mobil
                WHERE id_mobil = p_id_mobil
                FOR UPDATE;

                IF stok_sekarang < p_jumlah THEN
                    SIGNAL SQLSTATE "45000"
                        SET MESSAGE_TEXT = "Stok mobil tidak mencukupi.";
                END IF;

                -- Simpan data penyewaan
                INSERT INTO penyewaan (
                    id_user,
                    id_mobil,
                    jumlah_sewa,
                    tanggal_sewa,
                    tanggal_kembali_rencana,
                    tanggal_kembali_aktual,
                    status,
                    denda,
                    created_at,
                    updated_at
                ) VALUES (
                    p_id_user,
                    p_id_mobil,
                    p_jumlah,
                    p_tanggal_sewa,
                    p_tanggal_kembali,
                    NULL,
                    "aktif",
                    0,
                    NOW(),
                    NOW()
                );

                -- Kurangi stok mobil
                UPDATE mobil
                SET jumlah     = jumlah - p_jumlah,
                    updated_at = NOW()
                WHERE id_mobil = p_id_mobil;
            END
        ');

        // ── PROCEDURE: kembalikan_mobil ──────────────────────────────
        // Mencatat pengembalian + menghitung denda + menambah stok kembali
        DB::unprepared('
            CREATE PROCEDURE kembalikan_mobil(
                IN p_id_sewa          INT,
                IN p_tanggal_aktual   DATE,
                IN p_tarif_denda_hari INT   -- denda per hari keterlambatan (Rp)
            )
            BEGIN
                DECLARE v_id_mobil          INT;
                DECLARE v_jumlah_sewa       INT;
                DECLARE v_rencana           DATE;
                DECLARE v_keterlambatan     INT DEFAULT 0;
                DECLARE v_total_denda       INT DEFAULT 0;
                DECLARE v_status_baru       VARCHAR(10);

                -- Ambil data penyewaan
                SELECT id_mobil,
                       jumlah_sewa,
                       tanggal_kembali_rencana
                INTO   v_id_mobil,
                       v_jumlah_sewa,
                       v_rencana
                FROM   penyewaan
                WHERE  id_sewa = p_id_sewa
                FOR UPDATE;

                -- Hitung hari keterlambatan (0 jika tidak terlambat)
                SET v_keterlambatan = GREATEST(0, DATEDIFF(p_tanggal_aktual, v_rencana));
                SET v_total_denda   = v_keterlambatan * p_tarif_denda_hari;

                -- Tentukan status
                IF v_keterlambatan > 0 THEN
                    SET v_status_baru = "terlambat";
                ELSE
                    SET v_status_baru = "selesai";
                END IF;

                -- Update penyewaan
                UPDATE penyewaan
                SET tanggal_kembali_aktual = p_tanggal_aktual,
                    status                 = v_status_baru,
                    denda                  = v_total_denda,
                    updated_at             = NOW()
                WHERE id_sewa = p_id_sewa;

                -- Kembalikan stok mobil
                UPDATE mobil
                SET jumlah     = jumlah + v_jumlah_sewa,
                    updated_at = NOW()
                WHERE id_mobil = v_id_mobil;
            END
        ');

        // ── FUNCTION: status_mobil ───────────────────────────────────
        // Mengembalikan label ketersediaan berdasarkan jumlah stok
        DB::unprepared('
            CREATE FUNCTION status_mobil(jumlah INT)
            RETURNS VARCHAR(20)
            DETERMINISTIC
            BEGIN
                DECLARE hasil VARCHAR(20);
                IF jumlah <= 0 THEN
                    SET hasil = "Tidak Tersedia";
                ELSE
                    SET hasil = "Tersedia";
                END IF;
                RETURN hasil;
            END
        ');

        // ── FUNCTION: hitung_denda ───────────────────────────────────
        // Menghitung total denda dari selisih tanggal dan tarif harian
        DB::unprepared('
            CREATE FUNCTION hitung_denda(
                tgl_rencana DATE,
                tgl_aktual  DATE,
                tarif_hari  INT
            )
            RETURNS INT
            DETERMINISTIC
            BEGIN
                DECLARE hari_terlambat INT;
                SET hari_terlambat = GREATEST(0, DATEDIFF(tgl_aktual, tgl_rencana));
                RETURN hari_terlambat * tarif_hari;
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS kembalikan_mobil');
        DB::unprepared('DROP PROCEDURE IF EXISTS sewa_mobil');
        DB::unprepared('DROP FUNCTION  IF EXISTS hitung_denda');
        DB::unprepared('DROP FUNCTION  IF EXISTS status_mobil');
    }
};