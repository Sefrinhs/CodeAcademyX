# CodeAcademyX

Platform kursus online (*learning management system*) berbasis Laravel 12 dengan dukungan multi-role (`student`, `instructor`, `superadmin`), pembayaran Midtrans Snap, login Google OAuth, quiz per materi, dan sertifikat otomatis.

## Kebutuhan Sistem

- PHP >= 8.2 (ekstensi `pdo_sqlite` atau `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`)
- Composer
- Node.js & npm
- Database SQLite (bawaan) atau MySQL / MariaDB

## Fitur Utama

- **Student**
  - Jelajahi katalog course di marketplace dan lihat detail materi.
  - Daftar course gratis langsung atau bayar course berbayar melalui Midtrans Snap.
  - Halaman belajar dengan dukungan materi video (YouTube/upload), file download, dan teks bacaan.
  - Pelacakan progres lesson, pengerjaan quiz, dan penerbitan sertifikat otomatis setelah semua materi selesai.
  - Forum tanya-jawab serta pemberian rating dan ulasan course.
- **Instructor**
  - Form pendaftaran instruktur (`/instructor/apply`) yang diverifikasi oleh SuperAdmin.
  - Kelola course, section, lesson (video/file/teks), dan quiz beserta soal pilihan gandanya.
  - Pantau daftar siswa yang terdaftar di masing-masing course.
- **SuperAdmin**
  - Manajemen pengguna (tambah, edit, nonaktifkan akun, reset password).
  - Review dan persetujuan pengajuan instruktur serta publikasi course.
  - Monitoring enrollment, transaksi pembayaran (beserta ekspor CSV), dan laporan platform.
  - Pengaturan tampilan platform serta kustomisasi template, tanda tangan, dan warna aksen sertifikat.
- **Pengajuan Kerjasama (`/partnerships`)**
  - Pencatatan pengajuan partnership beserta unggah dan unduh dokumen proposal.

## Instalasi Lokal

1. **Install dependensi PHP dan frontend**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan file `.env` dan application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   > Untuk Windows PowerShell, gunakan `Copy-Item .env.example .env`.

3. **Konfigurasi database**
   Secara default `.env.example` menggunakan SQLite (`database/database.sqlite`). Jika memakai MySQL, sesuaikan bagian `DB_*` di `.env`.

   Setelah itu jalankan migrasi, seeder, dan symlink storage:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

4. **Jalankan aplikasi**
   Untuk mode development (server Laravel, queue, log, dan Vite sekaligus):
   ```bash
   composer run dev
   ```
   Atau build aset sekali lalu jalankan server biasa:
   ```bash
   npm run build
   php artisan serve
   ```

## Konfigurasi Integrasi (Opsional)

Tambahkan variabel berikut di `.env` jika ingin mengaktifkan pembayaran Midtrans atau login Google:

```env
# Midtrans
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true

# Google OAuth
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

## Akun Default Seeder

`SuperAdminSeeder` (otomatis dijalankan lewat `php artisan db:seed`) membuat akun SuperAdmin berikut:

- **Email:** `superadmin@codeakademyx.test`
- **Password:** `password123`

## Pengujian

Jalankan test suite dengan:

```bash
php artisan test
```
