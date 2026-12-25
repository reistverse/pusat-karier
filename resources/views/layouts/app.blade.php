<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pusat Karier dan Alumni')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Mulish:wght@700;800&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-pka-surface font-sans text-pka-ink antialiased">
@php
    $navItems = [
        ['label' => 'Beranda', 'href' => '/', 'active' => request()->is('/')],
        ['label' => 'Lowongan', 'href' => '/lowongan', 'active' => request()->is('lowongan*')],
        ['label' => 'Alumni', 'href' => '/alumni', 'active' => request()->is('alumni*')],
        ['label' => 'Berita', 'href' => '/berita', 'active' => request()->is('berita*')],
        ['label' => 'Pengumuman', 'href' => '/pengumuman', 'active' => request()->is('pengumuman*')],
    ];
@endphp

<header class="sticky top-0 z-30 border-b border-pka-primary-container bg-pka-primary text-white"
        x-data="{ open: false }"
        @keydown.escape.window="open = false">
    <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="/" class="flex min-w-0 shrink-0 items-center gap-2.5 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-pka-accent font-display text-sm font-extrabold text-pka-on-accent">
                PKA
            </span>
            <span class="flex min-w-0 flex-col leading-tight">
                <span class="truncate font-display text-sm font-bold text-white sm:text-base">Pusat Karier &amp; Alumni</span>
                <span class="hidden truncate text-[11px] font-medium text-pka-on-primary-container/90 sm:block">Portal Karier &amp; Jejaring</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
            @foreach ($navItems as $nav)
                <a href="{{ $nav['href'] }}"
                   @if ($nav['active']) aria-current="page" @endif
                   class="inline-flex h-16 items-center border-b-2 px-3 text-sm font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-pka-accent {{ $nav['active'] ? 'border-pka-accent text-pka-accent' : 'border-transparent text-pka-on-primary-container hover:text-white' }}">
                    {{ $nav['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-2.5">
            @auth
                <a href="/admin/posts"
                   class="hidden items-center gap-1.5 rounded-lg bg-pka-accent px-4 py-2 text-sm font-semibold text-pka-on-accent transition-colors duration-150 hover:bg-pka-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:inline-flex">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    <span>Admin</span>
                </a>
            @else
                <a href="/login"
                   class="hidden items-center gap-1.5 rounded-lg bg-pka-accent px-4 py-2 text-sm font-semibold text-pka-on-accent transition-colors duration-150 hover:bg-pka-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:inline-flex">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Masuk</span>
                </a>
            @endauth

            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-nav"
                    aria-label="Toggle menu navigasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-pka-on-primary-container/40 text-white transition-colors duration-150 hover:bg-pka-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent lg:hidden">
                <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <nav id="mobile-nav"
         aria-label="Navigasi seluler"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="border-t border-pka-primary bg-pka-primary-container px-4 py-3 lg:hidden">
        <div class="mx-auto flex max-w-7xl flex-col gap-1">
            @foreach ($navItems as $nav)
                <a href="{{ $nav['href'] }}"
                   @if ($nav['active']) aria-current="page" @endif
                   class="rounded-lg px-3 py-2.5 text-sm font-semibold transition-colors duration-150 {{ $nav['active'] ? 'bg-pka-primary text-pka-accent' : 'text-pka-on-primary-container hover:bg-pka-primary/60 hover:text-white' }}">
                    {{ $nav['label'] }}
                </a>
            @endforeach
            @auth
                <a href="/admin/posts" class="mt-2 inline-flex items-center justify-center gap-2 rounded-lg bg-pka-accent px-4 py-2.5 text-sm font-semibold text-pka-on-accent hover:bg-pka-accent-hover">
                    Panel Admin
                </a>
            @else
                <a href="/login" class="mt-2 inline-flex items-center justify-center gap-2 rounded-lg bg-pka-accent px-4 py-2.5 text-sm font-semibold text-pka-on-accent hover:bg-pka-accent-hover">
                    Masuk ke Portal
                </a>
            @endauth
        </div>
    </nav>
</header>

<main class="flex w-full flex-1 flex-col">
    @yield('hero')

    <div class="@yield('container_class', 'mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8')">
        @if (session('ok'))
            <div role="status" class="mb-6 flex items-start gap-2.5 rounded-xl border border-pka-success/25 bg-emerald-50 px-4 py-3 text-sm font-medium text-pka-success">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ session('ok') }}</span>
            </div>
        @endif

        @if ($errors->any() && !View::hasSection('inline_errors'))
            <div role="alert" class="mb-6 rounded-xl border border-pka-error/25 bg-pka-error-bg px-4 py-3 text-sm text-pka-error-ink">
                <p class="font-semibold">Mohon periksa kembali data yang dimasukkan:</p>
                <ul class="mt-1.5 list-disc space-y-0.5 pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="mt-auto border-t border-pka-primary-container bg-pka-primary text-white">
    <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-10 sm:px-6 md:grid-cols-12 lg:px-8">
        <div class="flex flex-col gap-2 md:col-span-5">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-pka-accent font-display text-xs font-extrabold text-pka-on-accent">
                    PKA
                </span>
                <p class="font-display text-lg font-bold text-white">Pusat Karier &amp; Alumni</p>
            </div>
            <p class="max-w-sm text-sm leading-relaxed text-pka-on-primary-container">
                Menghubungkan mahasiswa, lulusan, dan alumni dengan peluang karier serta informasi resmi kampus dalam satu portal terpadu.
            </p>
        </div>

        <div class="flex flex-col gap-2.5 md:col-span-4">
            <p class="font-display text-sm font-bold tracking-wide text-pka-accent uppercase">Tautan Cepat</p>
            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm text-pka-on-primary-container">
                <a href="/lowongan" class="rounded hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">Lowongan Kerja</a>
                <a href="/alumni" class="rounded hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">Direktori Alumni</a>
                <a href="/berita" class="rounded hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">Berita</a>
                <a href="/pengumuman" class="rounded hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">Pengumuman</a>
            </div>
        </div>

        <div class="flex flex-col justify-between gap-3 md:col-span-3 md:items-end">
            @auth
                <a href="/admin/posts" class="text-sm font-semibold text-pka-accent underline underline-offset-4 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                    Buka Panel Admin
                </a>
            @else
                <a href="/login" class="text-sm font-semibold text-pka-accent underline underline-offset-4 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                    Akses Panel Admin
                </a>
            @endauth
            <p class="text-xs text-pka-on-primary-container/90">© {{ date('Y') }} Pusat Karier dan Alumni</p>
        </div>
    </div>
</footer>
</body>
</html>
