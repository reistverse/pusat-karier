@extends('layouts.app')

@section('title', 'Admin ' . $config['label'] . ' — Pusat Karier dan Alumni')

@section('content')
<div class="flex flex-col gap-6">
    {{-- Navigasi modul admin --}}
    <div class="flex flex-col gap-3 rounded-xl border border-pka-border bg-white p-3 sm:flex-row sm:items-center sm:justify-between">
        <nav aria-label="Menu modul admin" class="flex min-w-0 flex-wrap gap-1.5">
            @foreach (config('modules') as $key => $m)
                @if (auth()->user()->role === 'admin' || $m['editor'])
                    <a href="{{ route('admin.index', $key) }}"
                       @if ($key === $module) aria-current="page" @endif
                       class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent sm:text-sm {{ $key === $module ? 'bg-pka-primary text-white' : 'border border-pka-border/80 bg-pka-surface text-pka-ink hover:border-pka-primary hover:bg-pka-surface-variant' }}">
                        {{ $m['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <form method="post" action="/logout" class="shrink-0">
            @csrf
            <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-pka-border bg-white px-3 py-1.5 text-xs font-semibold text-pka-error transition-colors duration-150 hover:border-pka-error hover:bg-pka-error-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-error sm:w-auto sm:text-sm">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>

    {{-- Header modul & tombol tambah --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-1">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="font-display text-2xl font-extrabold tracking-tight text-pka-ink">{{ $config['label'] }}</h1>
                <span class="inline-flex items-center rounded-full {{ auth()->user()->role === 'admin' ? 'bg-pka-accent text-pka-on-accent' : 'bg-pka-surface-variant text-pka-primary' }} px-2.5 py-0.5 text-xs font-semibold capitalize">
                    {{ auth()->user()->role }}
                </span>
            </div>
            <p class="text-sm text-pka-muted tabular-nums">Total {{ $items->total() }} data terdaftar.</p>
        </div>

        <a href="{{ route('admin.create', $module) }}"
           class="inline-flex w-fit items-center justify-center gap-1.5 rounded-lg bg-pka-primary px-4 py-2.5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-pka-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah</span>
        </a>
    </div>

    {{-- Tabel CRUD responsif --}}
    <div class="w-full overflow-hidden rounded-xl border border-pka-border bg-white">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead class="border-b border-pka-border bg-pka-surface-low">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-xs font-semibold tracking-wide text-pka-muted uppercase">Data</th>
                        @if ($module === 'jobs')
                            <th scope="col" class="hidden px-4 py-3 text-xs font-semibold tracking-wide text-pka-muted uppercase md:table-cell">Perusahaan &amp; Lokasi</th>
                            <th scope="col" class="hidden px-4 py-3 text-xs font-semibold tracking-wide text-pka-muted uppercase sm:table-cell">Batas</th>
                        @elseif ($module === 'alumni')
                            <th scope="col" class="hidden px-4 py-3 text-xs font-semibold tracking-wide text-pka-muted uppercase md:table-cell">Program Studi</th>
                            <th scope="col" class="hidden px-4 py-3 text-xs font-semibold tracking-wide text-pka-muted uppercase sm:table-cell">Lulus</th>
                        @elseif ($module === 'users')
                            <th scope="col" class="hidden px-4 py-3 text-xs font-semibold tracking-wide text-pka-muted uppercase md:table-cell">Email</th>
                            <th scope="col" class="hidden px-4 py-3 text-xs font-semibold tracking-wide text-pka-muted uppercase sm:table-cell">Peran</th>
                        @else
                            <th scope="col" class="hidden px-4 py-3 text-xs font-semibold tracking-wide text-pka-muted uppercase sm:table-cell">Diperbarui</th>
                        @endif
                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold tracking-wide text-pka-muted uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pka-border/70">
                    @forelse ($items as $item)
                        <tr class="transition-colors duration-150 hover:bg-pka-surface-low/60">
                            <td class="px-4 py-3.5 align-middle">
                                <p class="text-sm font-semibold text-pka-ink break-words">{{ $item->title ?? $item->name }}</p>
                                @if ($module === 'jobs')
                                    <p class="mt-0.5 text-xs text-pka-muted md:hidden break-words">
                                        {{ $item->company }} · {{ $item->location }}
                                        @if ($item->deadline) · Batas {{ \Illuminate\Support\Carbon::parse($item->deadline)->format('d/m/Y') }} @endif
                                    </p>
                                @elseif ($module === 'alumni')
                                    <p class="mt-0.5 text-xs text-pka-muted md:hidden break-words">
                                        {{ $item->major }} · Lulus {{ $item->graduation_year }}
                                    </p>
                                @elseif ($module === 'users')
                                    <p class="mt-0.5 text-xs text-pka-muted md:hidden break-words">
                                        {{ $item->email }} · <span class="capitalize font-semibold">{{ $item->role }}</span>
                                    </p>
                                @elseif ($item->updated_at)
                                    <p class="mt-0.5 text-xs text-pka-muted tabular-nums sm:hidden">
                                        {{ $item->updated_at->format('d/m/Y') }}
                                    </p>
                                @endif
                            </td>

                            @if ($module === 'jobs')
                                <td class="hidden px-4 py-3.5 align-middle text-sm text-pka-muted md:table-cell">
                                    {{ $item->company }} · {{ $item->location }}
                                </td>
                                <td class="hidden px-4 py-3.5 align-middle font-mono text-xs text-pka-ink tabular-nums sm:table-cell whitespace-nowrap">
                                    {{ $item->deadline ? \Illuminate\Support\Carbon::parse($item->deadline)->format('d/m/Y') : '-' }}
                                </td>
                            @elseif ($module === 'alumni')
                                <td class="hidden px-4 py-3.5 align-middle text-sm text-pka-muted md:table-cell">
                                    {{ $item->major }}
                                </td>
                                <td class="hidden px-4 py-3.5 align-middle font-mono text-xs text-pka-ink tabular-nums sm:table-cell whitespace-nowrap">
                                    {{ $item->graduation_year }}
                                </td>
                            @elseif ($module === 'users')
                                <td class="hidden px-4 py-3.5 align-middle text-sm text-pka-muted md:table-cell">
                                    {{ $item->email }}
                                </td>
                                <td class="hidden px-4 py-3.5 align-middle sm:table-cell whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full {{ $item->role === 'admin' ? 'bg-pka-accent text-pka-on-accent' : 'bg-pka-surface-variant text-pka-primary' }} px-2.5 py-0.5 text-xs font-semibold capitalize">
                                        {{ $item->role }}
                                    </span>
                                </td>
                            @else
                                <td class="hidden px-4 py-3.5 align-middle font-mono text-xs text-pka-muted tabular-nums sm:table-cell whitespace-nowrap">
                                    {{ $item->updated_at ? $item->updated_at->format('d/m/Y') : '-' }}
                                </td>
                            @endif

                            <td class="px-4 py-3.5 align-middle text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.edit', [$module, $item->id]) }}"
                                       class="rounded-lg border border-pka-border bg-white px-3 py-1.5 text-xs font-semibold text-pka-primary transition-colors duration-150 hover:border-pka-primary hover:bg-pka-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                                        Ubah
                                    </a>
                                    <form method="post" action="{{ route('admin.destroy', [$module, $item->id]) }}" x-data @submit="if (!confirm('Hapus data ini?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-pka-error/30 bg-white px-3 py-1.5 text-xs font-semibold text-pka-error transition-colors duration-150 hover:border-pka-error hover:bg-pka-error-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-error">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ in_array($module, ['jobs', 'alumni', 'users']) ? 4 : 3 }}" class="px-4 py-10 text-center">
                                <p class="font-display text-sm font-bold text-pka-ink">Belum ada data.</p>
                                <p class="mt-1 text-xs text-pka-muted">Klik tombol <span class="font-semibold text-pka-primary">Tambah</span> untuk mulai menambahkan data.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($items->hasPages())
        <div class="pt-1">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
