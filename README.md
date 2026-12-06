# Sistem Informasi Manajemen Inventaris & Penyewaan Perlengkapan Rias Pengantin

Aplikasi web internal untuk **Admin / Owner** guna mengelola inventaris perlengkapan rias pengantin satuan, label & pemindaian QR Code melalui kamera browser smartphone, transaksi penyewaan, pengembalian bertahap beserta pemeriksaan kondisi, pengingat jatuh tempo/keterlambatan otomatis, monitoring status, riwayat barang, dan laporan.

## Teknologi Utama
- **Backend / Fullstack**: PHP 8.3+ & Laravel 13
- **Database**: MySQL (konfigurasi default pada `.env`)
- **Frontend**: Blade + Bootstrap 5 + Bootstrap Icons
- **QR Code**:
  - Generator QR SVG: `bacon/bacon-qr-code`
  - Pemindai Kamera Smartphone/Desktop: `html5-qrcode` (+ fallback input manual `kode_barang`)
- **Ekspor Laporan**: Print-friendly view, CSV (UTF-8 BOM), dan PDF (`barryvdh/laravel-dompdf`)

## Fitur Utama
1. **Autentikasi Admin / Owner** (`username` & `password` ter-hash, middleware proteksi seluruh rute manajemen).
2. **Pengingat Pengembalian Terlambat / Jatuh Tempo**:
   - Deteksi otomatis melewati `tanggal_jatuh_tempo` via middleware `sync.overdue` dan command terjadwal `php artisan app:sync-overdue-rentals`.
   - Badge notifikasi di Topbar + panel pengingat khusus di Dashboard dengan aksi cepat ke Pengembalian Barang & tombol WhatsApp/Telepon.
   - Status barang `disewa` otomatis ditandai `terlambat`, sedangkan status `rusak` atau `hilang` hanya dicatat melalui pemeriksaan admin.
3. **Dashboard Ringkas**: Total Barang, Tersedia, Disewa, Terlambat, Rusak, Hilang, Pengingat Terlambat, Transaksi Terbaru, Barang Perlu Diperiksa, dan Aktivitas Terbaru.
4. **Manajemen Kategori, Data Barang & QR Code**:
   - CRUD kategori & unit barang (`kode_barang` dan `qr_code` unik).
   - Cetak label QR Code satuan/massal & unduh QR SVG.
   - Halaman Scan QR via kamera belakang/depan smartphone + fallback manual.
5. **Manajemen Data Penyewa**: CRUD penyewa beserta riwayat transaksi penyewaan lengkap.
6. **Transaksi Penyewaan & Pengembalian Bertahap**:
   - Validasi ketat anti double-booking (barang harus berstatus `tersedia` dan tidak sedang berada pada transaksi aktif lain).
   - Pencocokan QR Code saat pengembalian beserta pemeriksaan kondisi per unit (`baik`, `rusak`, `belum_ditemukan`).
   - Pengembalian bertahap: transaksi baru berstatus `selesai` setelah seluruh unit dalam transaksi diproses.
7. **Monitoring Status, Riwayat Barang & Laporan**: Filter rentang tanggal, cetak, ekspor CSV & PDF.

## Cara Menjalankan di Lokal (Windows / XAMPP)

1. **Siapkan Database MySQL**
   - Jalankan Apache & MySQL dari **XAMPP Control Panel**.
   - Buka phpMyAdmin (`http://localhost/phpmyadmin`) atau MySQL CLI, lalu buat database baru:
     ```sql
     CREATE DATABASE inventaris_rias_pengantin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```

2. **Konfigurasi `.env`**
   Pastikan bagian database pada file `.env` sesuai dengan MySQL lokal Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=inventaris_rias_pengantin
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Instalasi Dependensi & Key (jika belum)**
   ```powershell
   composer install
   php artisan key:generate
   ```

4. **Jalankan Migrasi, Seeder & Storage Link**
   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Jalankan Server Lokal**
   ```powershell
   php artisan serve
   ```
   Akses aplikasi melalui browser di: `http://127.0.0.1:8000`

   > **Catatan Kamera Smartphone**: Browser mobile mewajibkan koneksi HTTPS (kecuali `localhost`) untuk akses kamera. Jika menguji via IP jaringan lokal dari HP, gunakan tunnel HTTPS (misal Cloudflare Tunnel / ngrok) atau gunakan input manual `kode_barang` sebagai fallback.

6. **Akun Login Contoh (Hasil Seeder)**
   - **Owner**: Username `owner` | Password `password123`
   - **Admin**: Username `admin` | Password `password123`

7. **Sinkronisasi Terjadwal Keterlambatan (Opsional di Background)**
   Selain sinkronisasi otomatis saat halaman diakses, Anda dapat menjalankan scheduler Laravel atau command manual:
   ```powershell
   php artisan app:sync-overdue-rentals
   # atau jalankan worker scheduler:
   php artisan schedule:work
   ```
