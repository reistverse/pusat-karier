@extends('layouts.app')
@section('content')
<nav class="mb-4 flex flex-wrap gap-2">
    @foreach (config('modules') as $key => $m)
        @if (auth()->user()->role === 'admin' || $m['editor'])<a href="{{ route('admin.index', $key) }}" class="rounded border bg-white px-3 py-1">{{ $m['label'] }}</a>@endif
    @endforeach
    <form method="post" action="/logout">@csrf<button class="px-3 py-1 underline">Keluar</button></form>
</nav>
<div class="mb-3 flex justify-between gap-2"><h1 class="text-2xl font-bold">{{ $config['label'] }}</h1><a href="{{ route('admin.create', $module) }}" class="rounded bg-teal-800 px-3 py-2 text-white">Tambah</a></div>
<div class="overflow-x-auto"><table class="w-full bg-white">
    @forelse ($items as $item)
        <tr class="border-b"><td class="p-3">{{ $item->title ?? $item->name }}</td>
        <td class="flex justify-end gap-3 p-3">
            <a href="{{ route('admin.edit', [$module, $item->id]) }}" class="underline">Ubah</a>
            <form method="post" action="{{ route('admin.destroy', [$module, $item->id]) }}" x-data @submit="if (!confirm('Hapus data ini?')) $event.preventDefault()">
                @csrf @method('DELETE')<button class="text-red-700">Hapus</button>
            </form>
        </td></tr>
    @empty
        <tr><td class="p-3">Belum ada data. Klik Tambah.</td></tr>
    @endforelse
</table></div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
