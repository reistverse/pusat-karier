@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginasi" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-xs font-medium text-pka-muted tabular-nums">
            Menampilkan
            <span class="font-semibold text-pka-ink">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-pka-ink">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-pka-ink">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Halaman sebelumnya"
                      class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-pka-border/70 bg-pka-surface-low px-2.5 text-pka-muted/60 cursor-not-allowed">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-pka-border bg-white px-2.5 text-pka-ink transition-colors duration-150 hover:border-pka-primary hover:bg-pka-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex h-9 min-w-9 items-center justify-center px-2 text-xs font-semibold text-pka-muted">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg bg-pka-primary px-3 text-xs font-semibold text-white tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}"
                               class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-pka-border bg-white px-3 text-xs font-semibold text-pka-ink tabular-nums transition-colors duration-150 hover:border-pka-primary hover:bg-pka-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                   class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-pka-border bg-white px-2.5 text-pka-ink transition-colors duration-150 hover:border-pka-primary hover:bg-pka-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="Halaman berikutnya"
                      class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-pka-border/70 bg-pka-surface-low px-2.5 text-pka-muted/60 cursor-not-allowed">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
