<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($items as $item)
        @php
            $hasDetailLink = !empty($item->slug) && isset($page);
            $detailUrl = $hasDetailLink ? route('show', [$page, $item->slug]) : null;
            $isAlumni = !empty($item->graduation_year);
            $isJob = !$isAlumni && !empty($item->deadline);
            $isAnnouncement = ($page ?? null) === 'pengumuman';
            $isNews = ($page ?? null) === 'berita';
            $displayTitle = $item->title ?? $item->name;
            $initials = collect(explode(' ', trim($displayTitle)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
        @endphp

        @if ($isAlumni)
            <article class="flex h-full min-w-0 flex-col justify-between gap-4 rounded-xl border border-pka-border bg-white p-5 transition-colors duration-150 hover:border-pka-primary">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3.5">
                        @if ($item->image)
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="h-14 w-14 shrink-0 rounded-full border border-pka-border object-cover">
                        @else
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-pka-border bg-pka-surface-variant font-display text-base font-bold text-pka-primary" aria-hidden="true">
                                {{ $initials ?: 'AL' }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <h3 class="font-display text-base font-bold leading-snug text-pka-ink break-words">{{ $item->name }}</h3>
                            <p class="mt-0.5 text-sm font-medium text-pka-primary break-words">{{ $item->position }}</p>
                            <p class="text-xs text-pka-muted break-words">{{ $item->company }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="inline-flex items-center rounded-full bg-pka-surface-variant px-2.5 py-0.5 text-xs font-semibold text-pka-primary">
                            {{ $item->major }}
                        </span>
                        <span class="inline-flex items-center rounded-full bg-pka-surface-low px-2.5 py-0.5 font-mono text-xs font-medium text-pka-muted tabular-nums">
                            Lulus {{ $item->graduation_year }}
                        </span>
                    </div>
                </div>
            </article>
        @else
            <article class="group flex h-full min-w-0 flex-col overflow-hidden rounded-xl border border-pka-border bg-white transition-all duration-150 hover:border-pka-primary hover:shadow-xs">
                @if ($item->image)
                    @if ($hasDetailLink)
                        <a href="{{ $detailUrl }}" class="block overflow-hidden bg-pka-surface-low">
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $displayTitle }}" class="h-44 w-full object-cover transition-transform duration-200 group-hover:scale-[1.02]">
                        </a>
                    @else
                        <div class="overflow-hidden bg-pka-surface-low">
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $displayTitle }}" class="h-44 w-full object-cover">
                        </div>
                    @endif
                @endif

                <div class="flex flex-1 flex-col justify-between gap-4 p-5">
                    <div class="flex min-w-0 flex-col gap-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            @if ($isJob)
                                <span class="inline-flex items-center rounded-full bg-pka-surface-variant px-2.5 py-0.5 text-xs font-semibold text-pka-primary">Lowongan</span>
                                <span class="inline-flex items-center gap-1 text-xs font-medium text-pka-muted tabular-nums">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    Batas {{ \Illuminate\Support\Carbon::parse($item->deadline)->format('d/m/Y') }}
                                </span>
                            @elseif ($isAnnouncement)
                                <span class="inline-flex items-center rounded-full bg-pka-accent/25 px-2.5 py-0.5 text-xs font-semibold text-pka-on-accent">Pengumuman</span>
                                @if ($item->created_at)
                                    <span class="text-xs font-medium text-pka-muted tabular-nums">{{ $item->created_at->format('d/m/Y') }}</span>
                                @endif
                            @elseif ($isNews)
                                <span class="inline-flex items-center rounded-full bg-pka-surface-variant px-2.5 py-0.5 text-xs font-semibold text-pka-primary">Berita</span>
                                @if ($item->created_at)
                                    <span class="text-xs font-medium text-pka-muted tabular-nums">{{ $item->created_at->format('d/m/Y') }}</span>
                                @endif
                            @endif
                        </div>

                        <h3 class="font-display text-lg font-bold leading-snug text-pka-ink break-words">
                            @if ($hasDetailLink)
                                <a href="{{ $detailUrl }}" class="rounded hover:text-pka-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                                    {{ $displayTitle }}
                                </a>
                            @else
                                {{ $displayTitle }}
                            @endif
                        </h3>

                        @if ($isJob)
                            <p class="text-sm font-medium text-pka-primary break-words">
                                {{ $item->company }} · <span class="text-pka-muted">{{ $item->location }}</span>
                            </p>
                        @endif

                        <p class="text-sm leading-relaxed text-pka-muted break-words">
                            {{ Str::limit($item->body, 110) }}
                        </p>
                    </div>

                    @if ($hasDetailLink)
                        <div class="flex items-center justify-end border-t border-pka-border/70 pt-3">
                            @if ($isJob)
                                <a href="{{ $detailUrl }}"
                                   class="inline-flex items-center justify-center rounded-lg bg-pka-primary px-4 py-2 text-xs font-semibold text-white transition-colors duration-150 hover:bg-pka-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                                    Lihat Detail
                                </a>
                            @else
                                <a href="{{ $detailUrl }}"
                                   class="inline-flex items-center gap-1 rounded text-sm font-semibold text-pka-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                                    <span>{{ $isAnnouncement ? 'Baca Pengumuman' : 'Baca Selengkapnya' }}</span>
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </article>
        @endif
    @empty
        <div class="col-span-full rounded-xl border border-dashed border-pka-border bg-white p-8 text-center">
            <p class="font-display text-base font-bold text-pka-ink">Belum ada data.</p>
            <p class="mt-1 text-sm text-pka-muted">Data yang sesuai akan tampil di sini setelah tersedia.</p>
        </div>
    @endforelse
</div>
