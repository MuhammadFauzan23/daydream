# Daydream — Laravel 12 UMKM Accounting

Aplikasi akuntansi UMKM hasil modernisasi dari Daydream PHP Native ke Laravel 12.

## Stack
- PHP 8.3.37 (minimum PHP 8.3)
- Laravel 12
- MySQL / MariaDB (default), PostgreSQL dapat digunakan dengan konfigurasi `.env`
- Blade + Bootstrap 5 + Bootstrap Icons + Chart.js

## Fitur yang tersedia
- Autentikasi berbasis Laravel session, password hashing, CSRF protection, remember me, logout.
- Role Developer, Pemilik, Karyawan dan pembatasan akses halaman manajemen pengguna.
- Dashboard ringkasan pendapatan, beban, laba/rugi sementara, grafik aktivitas, transaksi terbaru.
- Chart of Accounts: CRUD akun, kategori akun, saldo normal, status aktif, perlindungan akun yang sudah dipakai.
- Input jurnal multi-baris dinamis; validasi debit/kredit, minimal dua baris, transaksi disimpan atomik.
- Jurnal umum dengan pencarian dan filter rentang tanggal.
- Buku besar, neraca saldo, laporan laba rugi.
- Ekspor data jurnal ke CSV.
- Profil pengguna dan usaha, ubah password.
- Seeder akun dasar akuntansi.

## Instalasi lokal (Laragon + PHP 8.3.37)
1. Extract folder `Daydream_Laravel12` ke `C:\laragon\www\Daydream_Laravel12`.
2. Di Laragon pilih **PHP → Version → php-8.3.37-nts-Win32-vs16-x64**, lalu buka terminal Laragon yang baru.
3. Pastikan PHP CLI aktif dan membaca `php.ini`:
   ```powershell
   where.exe php
   php -v
   php --ini
   ```
   Pastikan `php -v` menunjukkan PHP 8.3.37 dan `php --ini` menunjukkan file `php.ini` dari folder PHP yang dipilih.
4. Di `php.ini`, pastikan `extension_dir` menunjuk ke folder `ext` versi PHP 8.3.37, lalu aktifkan extension yang diperlukan:
   ```ini
   extension_dir = "C:\laragon\bin\php\php-8.3.37-nts-Win32-vs16-x64\ext"
   extension=curl
   extension=fileinfo
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   extension=mysqli
   extension=zip
   ```
   Simpan, buka terminal baru, lalu verifikasi `php -m` menampilkan `openssl`, `curl`, `mbstring`, `pdo_mysql`, dan `fileinfo` tanpa warning DLL.
5. Pastikan Composer tersedia. Jika memakai Composer bawaan Laragon, jalankan:
   ```powershell
   php C:\laragon\bin\composer\composer.phar --version
   ```
6. Buat database MySQL bernama `daydream` melalui HeidiSQL/phpMyAdmin atau MySQL CLI.
7. Dari terminal, masuk ke folder project dan jalankan:
   ```powershell
   cd C:\laragon\www\Daydream_Laravel12
   php C:\laragon\bin\composer\composer.phar install
   Copy-Item .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   Jika perintah `composer` sudah dikenali di PATH, `composer install` dapat digunakan sebagai pengganti perintah Composer PHAR di atas.
8. Buka `http://127.0.0.1:8000`.

> Catatan: Composer membutuhkan extension OpenSSL aktif. Jangan menonaktifkan TLS untuk melewati error OpenSSL. PHP 8.3.37 NTS cocok untuk CLI/Artisan; jika menjalankan Apache dengan mod_php, gunakan build Thread Safe (TS) yang sesuai.

## Akun demo awal
- Username: `admin`
- Password: `password`

**Wajib:** ubah password demo setelah login dan jangan gunakan kredensial demo di server production.

## Konfigurasi PostgreSQL
Atur `DB_CONNECTION=pgsql`, `DB_PORT=5432`, nama database, username, dan password pada `.env`. Pastikan ekstensi `pdo_pgsql` aktif.

## Migrasi data dari aplikasi lama
Database lama `db_akuntansi` menggunakan tabel `user2`, `akun`, `transaksi`, dan `backup`. Struktur Laravel baru dinormalisasi menjadi `users`, `accounts`, `journal_entries`, dan `journal_lines`. Data lama tidak otomatis dimasukkan agar tidak merusak relasi atau mengubah password lama secara tidak teruji. Lakukan backup database lama terlebih dahulu; berikutnya dapat dibuatkan importer khusus yang memetakan:
- `user2` → `users` (verifikasi hash password dan mapping role)
- `akun` → `accounts` (mapping nama/kode/kategori)
- `transaksi` → `journal_entries` + `journal_lines` (kelompokkan baris berdasarkan tanggal dan keterangan, lalu validasi balance)
- `backup` → histori/arsip sesuai kebijakan retensi

## Catatan fitur lanjutan
Fondasi berikut belum diaktifkan: laporan arus kas, neraca posisi keuangan, jurnal penyesuaian/penutupan, upload bukti transaksi, multi-tenant usaha yang terisolasi, notifikasi Telegram, PDF cetak, approval transaksi, audit log, dan rekonsiliasi bank. Beberapa di antaranya membutuhkan keputusan alur bisnis sebelum implementasi production.

### Keamanan sebelum push
- Jangan pernah menjalankan `git add -f .env` atau mengunggah isi `.env`; file tersebut berisi konfigurasi lokal dan rahasia.
- Periksa `git status` sebelum setiap commit. Jika `.env` pernah terlanjur masuk commit, menghapusnya saja tidak cukup—ganti semua kredensial yang ada di dalamnya.
- Jangan mengunggah password akun demo, dump database, atau credential lain ke repository.

## Keamanan production
- Set `APP_ENV=production`, `APP_DEBUG=false`, gunakan HTTPS.
- Gunakan password unik dan kuat; ganti akun demo.
- Batasi akses database dan backup secara berkala.
- Jalankan `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
- Jangan commit `.env` ke Git.
