# Portal Pusat Karier dan Alumni

Portal web untuk menghubungkan mahasiswa, lulusan, dan alumni dengan informasi lowongan kerja, berita karier, pengumuman resmi, profil lembaga, serta direktori alumni dalam satu aplikasi terpadu. Spesifikasi produk mengacu pada [`docs/PRD.md`](docs/PRD.md).

## Fitur Utama

- **Publik**
  - Beranda (`/`) dengan hero & pencarian lowongan, ringkasan konten, pengumuman terbaru, sambutan, visi-misi, program studi, dan fasilitas.
  - Daftar & pencarian: Berita (`/berita`), Pengumuman (`/pengumuman`), Lowongan (`/lowongan`), dan Direktori Alumni (`/alumni`).
  - Halaman detail dengan slug unik untuk berita, pengumuman, dan lowongan.
  - Privasi data: direktori alumni publik **tidak** menampilkan kontak pribadi.
- **Admin (`/admin/{module}`)**
  - Autentikasi sesi (`/login`, `/logout`).
  - CRUD terpusat untuk 8 modul yang diatur di [`config/modules.php`](config/modules.php): `posts`, `announcements`, `jobs`, `alumni`, `study_programs`, `facilities`, `settings`, dan `users`.
  - Pembatasan hak akses via middleware `EnsureModuleAccess`:
    - `admin`: seluruh modul.
    - `editor`: `posts` (Berita), `announcements` (Pengumuman), dan `jobs` (Lowongan). Mengakses modul khusus admin seperti `/admin/users` mengembalikan HTTP `403`.

## Stack & Arsitektur

| Lapisan | Teknologi / Referensi |
|---|---|
| Backend | PHP (`^8.3` di `composer.json`; dependensi terpasang membutuhkan PHP `>= 8.4.1`), `laravel/framework` (`^13.0` di `composer.json`, terkunci `v13.49.0` di `composer.lock`), `league/flysystem-aws-s3-v3` (`^3.35`) |
| Frontend | Blade, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js (`^3.17.6`), Vite (`^7.0.7`) dengan keluaran build di `public/build` |
| Desain | Sistem desain dan referensi layar hasil ekspor Google Stitch di folder [`design/`](design/) (`DESIGN.md`, `design-system.json`, `components/`, `screens/`) |
| Database (Lokal) | MySQL |
| Database (Online) | PostgreSQL (Supabase) |
| Storage (Lokal) | Disk `public` (`storage/app/public` ditautkan ke `public/storage`) |
| Storage (Online) | Bucket S3 publik bernama `karier` di Supabase Storage |
| Konfigurasi CRUD | [`config/modules.php`](config/modules.php) mengatur model, label, izin `editor`, dan aturan validasi tiap modul |
| Pengujian | PHPUnit (`^12.5.12`) dengan 5 *feature test* di [`tests/Feature/PortalTest.php`](tests/Feature/PortalTest.php) |

### Struktur Direktori Penting

- `app/Http/Controllers/` — `PublicController`, `AdminController`, `AuthController`.
- `app/Http/Middleware/EnsureModuleAccess.php` — otorisasi akses modul berdasarkan `role`.
- `config/modules.php` — definisi tunggal modul CRUD admin.
- `resources/views/` — view Blade publik, autentikasi, panel admin, dan paginasi kustom (`vendor/pagination/tailwind.blade.php`).
- `resources/css/app.css` & `resources/js/app.js` — token tema Tailwind v4 dan inisialisasi Alpine.js.
- `design/` — dokumentasi sistem desain, komponen HTML kanonik, dan ekspor layar Stitch.
- `api/index.php` & `vercel.json` — titik masuk dan konfigurasi serverless untuk Vercel.

## Cara Menjalankan Lokal

### Prasyarat

- PHP 8.4 (pada Windows dengan Laragon, contoh: `C:\laragon\bin\php\php-8.4.26-Win32-vs17-x64\php.exe`)
- Composer
- Node.js & npm
- MySQL (buat database kosong, misalnya `pusat_karier`)

> Jika terminal masih memakai PHP versi lama dari `PATH` (misalnya XAMPP PHP 8.2), jalankan perintah melalui terminal Laragon atau panggil biner PHP 8.4 secara eksplisit.

### Langkah Instalasi

```bash
composer install
npm install
```

Salin `.env.example` menjadi `.env`, lalu sesuaikan variabel lingkungan lokal berikut (jangan commit `.env`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pusat_karier
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
SEED_PASSWORD=<isi-password-pilihan-anda>
```

Setelah `.env` siap, jalankan:

```bash
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Untuk pengembangan UI dengan *hot reload*, jalankan `npm run dev` di terminal terpisah.

### Pengujian

```bash
php artisan test
```

Rangkaian tes di `tests/Feature/PortalTest.php` memverifikasi pembatasan akses `editor` di `/admin/users`, redirect tamu ke `/login`, pembuatan slug unik lowongan, validasi form kosong, dan akses halaman publik.

## Akun Seed Uji

`DatabaseSeeder` membuat dua akun awal menggunakan nilai environment variable `SEED_PASSWORD` (jika tidak diisi, seeder memakai fallback bawaan yang wajib segera diganti):

| Email | Role | Akses Modul Admin |
|---|---|---|
| `admin@karier.test` | `admin` | Semua modul (`posts`, `announcements`, `jobs`, `alumni`, `study_programs`, `facilities`, `settings`, `users`) |
| `editor@karier.test` | `editor` | `posts`, `announcements`, `jobs` |

Jangan pernah menulis atau meng-commit nilai `SEED_PASSWORD`, `APP_KEY`, kredensial database, maupun kunci S3 asli ke repositori.

## Catatan Deploy (GitHub → Vercel)

Repositori sudah menyertakan [`vercel.json`](vercel.json) dan [`api/index.php`](api/index.php) dengan runtime `vercel-php@0.9.0`, `outputDirectory: public`, serta konfigurasi cache/view di `/tmp`, `SESSION_DRIVER=cookie`, `CACHE_STORE=array`, `LOG_CHANNEL=stderr`, dan `QUEUE_CONNECTION=sync`.

Langkah ringkas deploy:

1. **Siapkan Supabase**
   - Gunakan database PostgreSQL Supabase.
   - Buat bucket publik bernama `karier` dan S3 access key; matikan Data API bila tidak digunakan.
2. **Migrasi & seed database online**
   - Jalankan `php artisan migrate --seed` dengan konfigurasi koneksi Supabase (dan `SEED_PASSWORD` yang kuat).
   - Setelah selesai, kembalikan `.env` lokal ke MySQL untuk pengembangan sehari-hari.
3. **Siapkan aset build Vite**
   - Saat ini `/public/build` tercantum di `.gitignore`. Karena runtime serverless Vercel PHP tidak selalu menjalankan `npm run build`, hapus `/public/build` dari `.gitignore`, jalankan `npm run build`, lalu commit dan push ke GitHub.
4. **Deploy di Vercel**
   - Import repositori GitHub ke proyek Vercel.
   - Isi Environment Variables langsung di dashboard Vercel (mengacu pada daftar kunci di `env-online.txt` tanpa menaruh nilai rahasia di repositori):
     - Aplikasi: `APP_ENV`, `APP_DEBUG`, `APP_KEY`, `APP_URL`
     - Database Supabase: `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE`
     - Storage S3 Supabase: `FILESYSTEM_DISK`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT`
   - Pastikan nilai `APP_KEY`, password database, dan kunci S3 dikelola hanya di Vercel / `.env` lokal yang diabaikan Git.
