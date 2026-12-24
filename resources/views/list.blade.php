@extends('layouts.app')
@section('content')
<h1 class="mb-4 text-3xl font-bold">{{ $title }}</h1>
<form class="mb-4 flex max-w-md gap-2">
    <input name="q" value="{{ $q }}" placeholder="Cari" aria-label="Cari" class="min-w-0 flex-1 rounded border bg-white p-2">
    <button class="rounded bg-teal-800 px-4 text-white">Cari</button>
</form>
@include('cards', ['page' => $page === 'alumni' ? null : $page])
<div class="mt-4">{{ $items->links() }}</div>
@endsection
