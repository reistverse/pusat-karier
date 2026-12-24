@extends('layouts.app')
@section('content')
<form method="post" action="/login" class="mx-auto grid max-w-sm gap-3">
    @csrf
    <h1 class="text-2xl font-bold">Masuk</h1>
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded border bg-white p-2"></label>
    <label>Password <input type="password" name="password" required class="w-full rounded border bg-white p-2"></label>
    <button class="rounded bg-teal-800 p-2 text-white">Masuk</button>
</form>
@endsection
