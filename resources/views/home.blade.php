@extends('layouts.app')
@section('content')
<section class="rounded-xl bg-teal-800 px-6 py-12 text-white">
    <h1 class="text-3xl font-bold md:text-5xl">Temukan kerja pertamamu lewat jejaring alumni</h1>
    <form action="/lowongan" class="mt-6 flex max-w-lg gap-2">
        <input name="q" placeholder="Cari posisi" aria-label="Cari posisi" class="min-w-0 flex-1 rounded bg-white p-3 text-slate-900">
        <button class="rounded bg-amber-400 px-5 font-semibold text-slate-900">Cari</button>
    </form>
</section>
<section class="my-8"><h2 class="text-2xl font-bold">Sambutan</h2><p>{{ $profile['sambutan'] ?? '' }}</p></section>
<section class="my-8 grid gap-4 md:grid-cols-2">
    <div><h2 class="text-2xl font-bold">Visi</h2><p>{{ $profile['visi'] ?? '' }}</p></div>
    <div><h2 class="text-2xl font-bold">Misi</h2><p class="whitespace-pre-line">{{ $profile['misi'] ?? '' }}</p></div>
</section>
@foreach ([['Lowongan terbaru', $jobs, 'lowongan'], ['Berita', $posts, 'berita'], ['Pengumuman', $announcements, 'pengumuman'], ['Program studi', $programs, null], ['Fasilitas', $facilities, null]] as [$heading, $list, $slugPage])
    <section class="my-8">
        <h2 class="mb-3 text-2xl font-bold">{{ $heading }}</h2>
        @include('cards', ['items' => $list, 'page' => $slugPage])
    </section>
@endforeach
@endsection
