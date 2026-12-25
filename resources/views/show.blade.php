@extends('layouts.app')

@section('title', $item->title . ' — Pusat Karier dan Alumni')

@php
    $segment = request()->segment(1);
    $backLabels = [
        'berita' => 'Kembali ke Daftar Berita',
        'pengumuman' => 'Kembali ke Daftar Pengumuman',
        'lowongan' => 'Kembali ke Daftar Lowongan',
    ];
    $badgeLabels = [
        'berita' => 'Berita',
        'pengumuman' => 'Pengumuman',
        'lowongan' => 'Lowongan Kerja',
    ];
@endphp

@section('content')
<div class="mx-auto flex w-full max-w-3xl flex-col gap-5">
    @if (isset($backLabels[$segment]))
        <div>
            <a href="{{ route('list', $segment) }}"
               class="inline-flex items-center gap-1.5 rounded text-sm font-semibold text-pka-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>{{ $backLabels[$segment] }}</span>
            </a>
        </div>
    @endif

    <article class="flex flex-col gap-6 rounded-2xl border border-pka-border bg-white p-5 sm:p-8">
        <header class="flex flex-col gap-4 border-b border-pka-border pb-6">
            <div class="flex flex-wrap items-center gap-2">
                @if (isset($badgeLabels[$segment]))
                    <span class="inline-flex items-center rounded-full {{ $segment === 'pengumuman' ? 'bg-pka-accent/30 text-pka-on-accent' : 'bg-pka-surface-variant text-pka-primary' }} px-2.5 py-0.5 text-xs font-semibold">
                        {{ $badgeLabels[$segment] }}
                    </span>
                @endif
                @if ($item->created_at)
                    <span class="text-xs font-medium text-pka-muted tabular-nums">
                        Diterbitkan {{ $item->created_at->format('d/m/Y') }}
                    </span>
                @endif
            </div>

            <h1 class="font-display text-2xl font-extrabold leading-tight tracking-tight text-pka-ink sm:text-3xl break-words">
                {{ $item->title }}
            </h1>

            @if (!empty($item->company))
                <div class="grid grid-cols-1 gap-3 pt-1 sm:grid-cols-3">
                    <div class="rounded-lg bg-pka-surface-low p-3.5">
                        <p class="text-xs font-medium text-pka-muted">Perusahaan</p>
                        <p class="mt-0.5 text-sm font-semibold text-pka-ink break-words">{{ $item->company }}</p>
                    </div>
                    <div class="rounded-lg bg-pka-surface-low p-3.5">
                        <p class="text-xs font-medium text-pka-muted">Lokasi</p>
                        <p class="mt-0.5 text-sm font-semibold text-pka-ink break-words">{{ $item->location }}</p>
                    </div>
                    <div class="rounded-lg bg-pka-surface-low p-3.5">
                        <p class="text-xs font-medium text-pka-muted">Batas Lamaran</p>
                        <p class="mt-0.5 text-sm font-semibold text-pka-primary tabular-nums">{{ \Illuminate\Support\Carbon::parse($item->deadline)->format('d/m/Y') }}</p>
                    </div>
                </div>
            @endif
        </header>

        @if ($item->image)
            <div class="overflow-hidden rounded-xl border border-pka-border bg-pka-surface-low">
                <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="max-h-[460px] w-full object-cover">
            </div>
        @endif

        <div class="max-w-none text-sm leading-7 text-pka-ink/90 whitespace-pre-line break-words sm:text-base">{{ $item->body }}</div>
    </article>
</div>
@endsection
