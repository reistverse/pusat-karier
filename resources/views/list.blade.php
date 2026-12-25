@extends('layouts.app')

@section('title', $title . ' — Pusat Karier dan Alumni')

@php
    $subtitles = [
        'berita' => 'Liputan kegiatan, informasi kampus, serta tips pengembangan karier.',
        'pengumuman' => 'Pengumuman resmi dan jadwal layanan Pusat Karier & Alumni.',
        'lowongan' => 'Temukan peluang kerja dan magang terbaru dari mitra industri.',
        'alumni' => 'Jelajahi jaringan alumni berdasarkan nama, program studi, dan tempat berkarya.',
    ];
@endphp

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col gap-3 border-b border-pka-border pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-extrabold tracking-tight text-pka-ink sm:text-3xl">{{ $title }}</h1>
            <p class="mt-1 text-sm text-pka-muted">{{ $subtitles[$page] ?? '' }}</p>
        </div>
        <span class="inline-flex w-fit shrink-0 items-center rounded-full bg-pka-surface-variant px-3 py-1 text-xs font-semibold text-pka-primary tabular-nums">
            {{ $items->total() }} data
        </span>
    </div>

    <form class="flex flex-col gap-3 rounded-xl border border-pka-border bg-white p-4 sm:flex-row sm:items-center">
        <div class="relative flex min-w-0 flex-1 items-center">
            <span class="pointer-events-none absolute left-3.5 text-pka-muted" aria-hidden="true">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>
            <input name="q"
                   value="{{ $q }}"
                   placeholder="Cari {{ strtolower($title) }}..."
                   aria-label="Cari"
                   class="w-full min-w-0 rounded-lg border border-pka-outline/70 bg-white py-2.5 pr-3.5 pl-10 text-sm text-pka-ink placeholder:text-pka-muted/70 transition-colors duration-150 focus:border-pka-primary focus:ring-2 focus:ring-pka-accent/70 focus:outline-none">
        </div>
        <div class="flex items-center gap-2">
            @if ($q !== '')
                <a href="{{ url()->current() }}"
                   class="inline-flex flex-1 items-center justify-center rounded-lg border border-pka-border bg-white px-4 py-2.5 text-sm font-semibold text-pka-muted transition-colors duration-150 hover:border-pka-primary hover:text-pka-primary sm:flex-initial">
                    Reset
                </a>
            @endif
            <button type="submit"
                    class="inline-flex flex-1 items-center justify-center rounded-lg bg-pka-accent px-5 py-2.5 text-sm font-semibold text-pka-on-accent transition-colors duration-150 hover:bg-pka-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-primary sm:flex-initial">
                Cari
            </button>
        </div>
    </form>

    @include('cards', ['page' => $page === 'alumni' ? null : $page])

    @if ($items->hasPages())
        <div class="border-t border-pka-border pt-6">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
