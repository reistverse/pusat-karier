<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($items as $item)
        <article class="rounded-lg border bg-white p-4">
            @if ($item->image)<img src="{{ Storage::url($item->image) }}" alt="" class="mb-3 h-40 w-full rounded object-cover">@endif
            <h3 class="font-semibold">
                @if ($item->slug && isset($page))<a class="underline" href="{{ route('show', [$page, $item->slug]) }}">{{ $item->title }}</a>
                @else {{ $item->title ?? $item->name }} @endif
            </h3>
            @if ($item->graduation_year)
                <p>{{ $item->position }}, {{ $item->company }}</p><p class="text-sm">{{ $item->major }}, lulus {{ $item->graduation_year }}</p>
            @else
                @if ($item->deadline)<p class="text-sm text-teal-800">{{ $item->company }}, {{ $item->location }}. Batas {{ \Illuminate\Support\Carbon::parse($item->deadline)->format('d/m/Y') }}</p>@endif
                <p class="text-sm">{{ Str::limit($item->body, 100) }}</p>
            @endif
        </article>
    @empty
        <p>Belum ada data.</p>
    @endforelse
</div>
