# Cara pasang
1. composer create-project laravel/laravel pusat-karier "^13.0"
2. Salin SEMUA isi folder zip ini ke dalam folder itu, timpa file yang sama.
3. composer require league/flysystem-aws-s3-v3
4. npm install && npm install alpinejs
5. Buat database MySQL "pusat_karier", lalu di .env:
   DB_CONNECTION=mysql, DB_DATABASE=pusat_karier, DB_USERNAME=root, DB_PASSWORD=
   FILESYSTEM_DISK=public, QUEUE_CONNECTION=sync, SEED_PASSWORD=(password pilihanmu)
6. php artisan storage:link
7. php artisan migrate:fresh --seed
8. php artisan test
9. npm run dev  (terminal 1)  dan  php artisan serve  (terminal 2)

Login: admin@karier.test atau editor@karier.test, password = SEED_PASSWORD.

# Online
- Supabase: buat bucket publik "karier" dan S3 access key; matikan Data API.
- Isi .env dengan env-online.txt, jalankan: php artisan migrate --seed
- Hapus /public/build dari .gitignore, npm run build, commit, push.
- Di Vercel: import repo, masukkan env-online.txt ke Environment Variables.
- Sesudah itu kembalikan .env ke MySQL untuk kerja lokal.
