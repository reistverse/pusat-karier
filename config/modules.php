<?php
// Satu daftar ini mengatur semua CRUD admin. 'editor' => true: editor boleh mengelola.
$text = 'required|string|max:150';
$long = 'required|string';
$img = 'nullable|image|max:2048';

return [
    'posts' => ['model' => App\Models\Post::class, 'label' => 'Berita', 'editor' => true,
        'fields' => ['title' => $text, 'body' => $long, 'image' => $img]],
    'announcements' => ['model' => App\Models\Announcement::class, 'label' => 'Pengumuman', 'editor' => true,
        'fields' => ['title' => $text, 'body' => $long]],
    'jobs' => ['model' => App\Models\Job::class, 'label' => 'Lowongan', 'editor' => true,
        'fields' => ['title' => $text, 'company' => $text, 'location' => $text, 'deadline' => 'required|date', 'body' => $long, 'image' => $img]],
    'alumni' => ['model' => App\Models\Alumni::class, 'label' => 'Alumni', 'editor' => false,
        'fields' => ['name' => $text, 'graduation_year' => 'required|integer|between:1980,2100', 'major' => $text, 'position' => $text, 'company' => $text, 'image' => $img]],
    'study_programs' => ['model' => App\Models\StudyProgram::class, 'label' => 'Program Studi', 'editor' => false,
        'fields' => ['name' => $text, 'body' => $long]],
    'facilities' => ['model' => App\Models\Facility::class, 'label' => 'Fasilitas', 'editor' => false,
        'fields' => ['name' => $text, 'body' => $long, 'image' => $img]],
    'settings' => ['model' => App\Models\Setting::class, 'label' => 'Profil (sambutan, visi, misi)', 'editor' => false,
        'fields' => ['name' => 'required|in:sambutan,visi,misi', 'body' => $long]],
    'users' => ['model' => App\Models\User::class, 'label' => 'Pengguna', 'editor' => false,
        'fields' => ['name' => $text, 'email' => 'required|email', 'password' => 'required|min:8', 'role' => 'required|in:admin,editor']],
];
