<?php
namespace Database\Seeders;

use App\Models\{Alumni, Announcement, Facility, Job, Post, Setting, StudyProgram, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'editor'] as $role) {
            User::updateOrCreate(['email' => "$role@karier.test"], [
                'name' => ucfirst($role), 'role' => $role,
                'password' => env('SEED_PASSWORD', 'ganti-password-ini'),
            ]);
        }
        foreach ([
            'sambutan' => 'Selamat datang di Pusat Karier dan Alumni. Kami menghubungkan mahasiswa, alumni, dan dunia kerja.',
            'visi' => 'Menjadi jembatan karier yang tepercaya bagi lulusan.',
            'misi' => 'Menyediakan info lowongan, mempererat jejaring alumni, dan membekali kesiapan kerja.',
        ] as $name => $body) Setting::updateOrCreate(compact('name'), compact('body'));

        foreach (range(1, 4) as $i) {
            Job::updateOrCreate(['slug' => "lowongan-contoh-$i"], ['title' => "Staf TI (contoh $i)", 'company' => "PT Contoh $i", 'location' => 'Banjarmasin', 'deadline' => now()->addDays(30), 'body' => 'Data contoh. Ganti lewat halaman admin.']);
            Alumni::updateOrCreate(['name' => "Alumni Contoh $i"], ['graduation_year' => 2020 + $i, 'major' => 'Teknik Informatika', 'position' => 'Programmer', 'company' => "PT Contoh $i"]);
        }
        Post::updateOrCreate(['slug' => 'bursa-kerja'], ['title' => 'Bursa kerja kampus', 'body' => 'Data contoh berita.']);
        Announcement::updateOrCreate(['slug' => 'tracer-study'], ['title' => 'Pengisian tracer study', 'body' => 'Data contoh pengumuman.']);
        StudyProgram::updateOrCreate(['name' => 'Teknik Informatika'], ['body' => 'Program studi bidang perangkat lunak dan jaringan.']);
        Facility::updateOrCreate(['name' => 'Ruang konsultasi karier'], ['body' => 'Tempat konsultasi CV dan wawancara.']);
    }
}
