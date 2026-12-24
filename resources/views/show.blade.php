@extends('layouts.app')
@section('content')
<article class="max-w-3xl">
    <h1 class="text-3xl font-bold">{{ $item->title }}</h1>
    @if ($item->company)<p class="text-teal-800">{{ $item->company }}, {{ $item->location }}. Batas {{ \Illuminate\Support\Carbon::parse($item->deadline)->format('d/m/Y') }}</p>@endif
    @if ($item->image)<img src="{{ Storage::url($item->image) }}" alt="" class="my-4 max-w-full rounded">@endif
    <p class="mt-4 whitespace-pre-line">{{ $item->body }}</p>
</article>
@endsection
