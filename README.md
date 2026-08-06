# Rental Mobil

Aplikasi rental mobil berbasis Laravel 12 untuk mengelola armada, booking, pembayaran, penyewaan, dan pengembalian kendaraan.

## Persiapan

1. Jalankan Apache dan MySQL melalui Laragon.
2. Buat database `rental_mobil`.
3. Salin `.env.example` menjadi `.env`, lalu isi koneksi database, `SEED_ADMIN_PASSWORD`, dan konfigurasi OAuth bila diperlukan.
4. Jalankan perintah berikut:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan optimize:clear
```

Untuk build aset frontend:

```bash
npm install
npm run build
```

## Alur Booking

1. Penyewa memilih mobil, jumlah unit, dan periode booking.
2. Sistem mengunci row mobil, mengecek stok, mengurangi stok, lalu membuat booking `pending`.
3. Penyewa mengunggah bukti pembayaran melalui halaman detail booking.
4. Admin memeriksa bukti di menu `Data Booking` dan mengonfirmasi booking.
5. Pada tanggal mulai, admin menekan `Mulai`; sistem membuat transaksi `Penyewaan`.
6. Penyewa mengembalikan kendaraan melalui menu `Riwayat Sewa`.
7. Sistem mengembalikan stok dan mengubah booking menjadi `selesai`.

Pembatalan sebelum transaksi dimulai mengembalikan stok secara atomik.

## Struktur Utama

- `app/Http/Controllers`: endpoint HTTP berdasarkan area fitur.
- `app/Http/Requests`: validasi dan otorisasi input.
- `app/Services/BookingService.php`: aturan bisnis booking dan reservasi stok.
- `app/Models`: relasi dan konfigurasi model database.
- `resources/views`: tampilan admin, penyewa, dan autentikasi.
- `database/migrations`: struktur tabel dan relasi database.

## Keamanan

- Semua form web menggunakan CSRF protection.
- Endpoint admin dan penyewa dilindungi middleware role.
- Login dan registrasi memiliki rate limit.
- Bukti pembayaran disimpan pada disk private dan hanya dapat diunduh admin yang sudah login.
- Upload memvalidasi MIME, ukuran, status upload, dan temporary path.
- Jangan menjalankan production dengan `APP_DEBUG=true`; gunakan HTTPS dan `SESSION_SECURE_COOKIE=true` di production.
