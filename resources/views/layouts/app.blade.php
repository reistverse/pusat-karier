<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Karier dan Alumni</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
<header class="bg-teal-900 text-white" x-data="{ open: false }">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 p-4">
        <a href="/" class="font-bold">Pusat Karier &amp; Alumni</a>
        <button class="md:hidden" @click="open = !open" :aria-expanded="open">Menu</button>
        <nav class="w-full gap-4 md:flex md:w-auto" :class="open ? 'grid' : 'hidden'">
            @foreach (['berita', 'pengumuman', 'lowongan', 'alumni'] as $p)
                <a href="/{{ $p }}" class="capitalize">{{ $p }}</a>
            @endforeach
            @auth <a href="/admin/posts">Admin</a> @else <a href="/login">Masuk</a> @endauth
        </nav>
    </div>
</header>
<main class="mx-auto max-w-6xl p-4">
    @if (session('ok'))<p class="mb-4 rounded bg-green-100 p-3">{{ session('ok') }}</p>@endif
    @if ($errors->any())<ul class="mb-4 rounded bg-red-100 p-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
    @yield('content')
</main>
<footer class="mt-12 bg-teal-900 p-6 text-center text-sm text-white">© {{ date('Y') }} Pusat Karier dan Alumni</footer>
</body>
</html>
