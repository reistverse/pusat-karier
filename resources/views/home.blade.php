@extends('layouts.app')

@section('title', 'Beranda — Pusat Karier dan Alumni')

@section('hero')
<section class="bg-pka-primary text-white">
    <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-8 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-16">
        <div class="flex min-w-0 flex-col gap-5 lg:col-span-8">
            <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-pka-primary-container px-3 py-1 text-xs font-semibold text-pka-accent">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                </svg>
                <span>Portal Resmi Karier &amp; Alumni</span>
            </span>

            <h1 class="font-display text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-[44px] lg:leading-[1.16] text-balance">
                Temukan kerja pertamamu lewat jejaring alumni
            </h1>

            <p class="max-w-2xl text-sm leading-relaxed text-pka-on-primary-container sm:text-base text-pretty">
                Akses lowongan kerja terbaru, berita karier, pengumuman resmi, dan direktori alumni lintas angkatan dalam satu portal terpadu.
            </p>

            <form action="/lowongan"
                  class="flex w-full max-w-xl flex-col gap-2.5 rounded-xl border border-pka-border/40 bg-white p-2.5 shadow-sm sm:flex-row sm:items-center">
                <div class="relative flex min-w-0 flex-1 items-center">
                    <span class="pointer-events-none absolute left-3 text-pka-muted" aria-hidden="true">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input name="q"
                           placeholder="Cari posisi lowongan..."
                           aria-label="Cari posisi"
                           class="w-full min-w-0 rounded-lg border border-transparent bg-pka-surface py-2.5 pr-3 pl-9 text-sm text-pka-ink placeholder:text-pka-muted focus:border-pka-primary focus:bg-white focus:ring-2 focus:ring-pka-accent/70 focus:outline-none">
                </div>
                <button type="submit"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-pka-accent px-5 py-2.5 text-sm font-semibold text-pka-on-accent transition-colors duration-150 hover:bg-pka-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-primary">
                    <span>Cari Lowongan</span>
                </button>
            </form>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="/lowongan"
                   class="inline-flex items-center gap-2 rounded-lg border border-pka-on-primary-container/40 bg-pka-primary-container px-4 py-2 text-sm font-semibold text-white transition-colors duration-150 hover:border-pka-accent hover:text-pka-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                    <span>Jelajahi Lowongan</span>
                </a>
                <a href="/alumni"
                   class="inline-flex items-center gap-2 rounded-lg border border-pka-on-primary-container/40 px-4 py-2 text-sm font-semibold text-pka-on-primary-container transition-colors duration-150 hover:border-white hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                    <span>Direktori Alumni</span>
                </a>
            </div>
        </div>

        <div class="hidden lg:col-span-4 lg:flex lg:justify-end">
            <div class="grid w-full max-w-sm grid-cols-1 gap-3 rounded-2xl border border-pka-on-primary-container/20 bg-pka-primary-container/70 p-5">
                <div class="flex items-center justify-between border-b border-pka-on-primary-container/15 pb-3">
                    <span class="text-xs font-semibold tracking-wide text-pka-on-primary-container uppercase">Ringkasan Portal</span>
                    <span class="h-2.5 w-2.5 rounded-full bg-pka-accent" aria-hidden="true"></span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-pka-primary/70 p-3.5">
                        <p class="font-display text-2xl font-extrabold text-pka-accent tabular-nums">{{ $jobs->count() }}</p>
                        <p class="text-xs font-medium text-pka-on-primary-container">Lowongan Aktif</p>
                    </div>
                    <div class="rounded-xl bg-pka-primary/70 p-3.5">
                        <p class="font-display text-2xl font-extrabold text-pka-accent tabular-nums">{{ $posts->count() }}</p>
                        <p class="text-xs font-medium text-pka-on-primary-container">Berita Terbaru</p>
                    </div>
                    <div class="rounded-xl bg-pka-primary/70 p-3.5">
                        <p class="font-display text-2xl font-extrabold text-pka-accent tabular-nums">{{ $announcements->count() }}</p>
                        <p class="text-xs font-medium text-pka-on-primary-container">Pengumuman</p>
                    </div>
                    <div class="rounded-xl bg-pka-primary/70 p-3.5">
                        <p class="font-display text-2xl font-extrabold text-pka-accent tabular-nums">{{ $programs->count() }}</p>
                        <p class="text-xs font-medium text-pka-on-primary-container">Program Studi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($announcements->isNotEmpty())
    @php($latestAnnouncement = $announcements->first())
    <section class="border-b border-pka-border bg-pka-surface-low">
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-2.5">
                <span class="shrink-0 rounded-full bg-pka-accent px-2.5 py-0.5 text-xs font-semibold text-pka-on-accent">Terbaru</span>
                <p class="truncate text-sm font-medium text-pka-ink">{{ $latestAnnouncement->title }}</p>
            </div>
            <a href="{{ route('show', ['pengumuman', $latestAnnouncement->slug]) }}"
               class="shrink-0 text-sm font-semibold text-pka-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent rounded">
                Baca Pengumuman →
            </a>
        </div>
    </section>
@endif
@endsection

@section('content')
<div class="flex flex-col gap-12">
    {{-- Lowongan Terbaru --}}
    <section class="flex flex-col gap-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-display text-2xl font-bold tracking-tight text-pka-ink sm:text-3xl">Lowongan terbaru</h2>
                <p class="mt-1 text-sm text-pka-muted">Peluang kerja dan magang aktif yang dapat segera dilamar.</p>
            </div>
            <a href="/lowongan"
               class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-pka-border bg-white px-4 py-2 text-sm font-semibold text-pka-primary transition-colors duration-150 hover:border-pka-primary hover:bg-pka-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                <span>Semua Lowongan</span>
            </a>
        </div>
        @include('cards', ['items' => $jobs, 'page' => 'lowongan'])
    </section>

    {{-- Sambutan, Visi & Misi --}}
    <section class="grid grid-cols-1 gap-6 rounded-2xl border border-pka-border bg-white p-5 sm:p-8 lg:grid-cols-12">
        <div class="flex flex-col gap-3 lg:col-span-6">
            <span class="w-fit rounded-full bg-pka-surface-variant px-2.5 py-0.5 text-xs font-semibold text-pka-primary">Profil</span>
            <h2 class="font-display text-2xl font-bold tracking-tight text-pka-ink">Sambutan</h2>
            <p class="text-sm leading-relaxed text-pka-muted whitespace-pre-line break-words">{{ $profile['sambutan'] ?? 'Belum ada sambutan.' }}</p>
        </div>

        <div class="grid grid-cols-1 gap-4 border-t border-pka-border pt-6 lg:col-span-6 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8">
            <div class="rounded-xl border border-pka-border/70 bg-pka-surface-low p-5">
                <h2 class="font-display text-lg font-bold text-pka-primary">Visi</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-pka-muted break-words">{{ $profile['visi'] ?? 'Belum ada visi.' }}</p>
            </div>
            <div class="rounded-xl border border-pka-border/70 bg-pka-surface-low p-5">
                <h2 class="font-display text-lg font-bold text-pka-primary">Misi</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-pka-muted whitespace-pre-line break-words">{{ $profile['misi'] ?? 'Belum ada misi.' }}</p>
            </div>
        </div>
    </section>

    {{-- Berita, Pengumuman, Program Studi, Fasilitas --}}
    @foreach ([
        ['Berita', 'Liputan kegiatan, panduan karier, dan kabar terbaru.', $posts, 'berita', 'Semua Berita'],
        ['Pengumuman', 'Informasi resmi dan jadwal layanan Pusat Karier & Alumni.', $announcements, 'pengumuman', 'Semua Pengumuman'],
        ['Program studi', 'Program studi yang terhubung dengan layanan karier.', $programs, null, null],
        ['Fasilitas', 'Sarana pendukung pengembangan karier mahasiswa dan alumni.', $facilities, null, null],
    ] as [$heading, $desc, $list, $slugPage, $ctaLabel])
        <section class="flex flex-col gap-5 border-t border-pka-border/80 pt-10">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-display text-2xl font-bold tracking-tight text-pka-ink sm:text-3xl">{{ $heading }}</h2>
                    <p class="mt-1 text-sm text-pka-muted">{{ $desc }}</p>
                </div>
                @if ($slugPage && $ctaLabel)
                    <a href="/{{ $slugPage }}"
                       class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-pka-border bg-white px-4 py-2 text-sm font-semibold text-pka-primary transition-colors duration-150 hover:border-pka-primary hover:bg-pka-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                        <span>{{ $ctaLabel }}</span>
                    </a>
                @endif
            </div>
            @include('cards', ['items' => $list, 'page' => $slugPage])
        </section>
    @endforeach
</div>
@endsection
