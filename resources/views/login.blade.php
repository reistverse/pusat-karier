@extends('layouts.app')

@section('title', 'Masuk Portal — Pusat Karier dan Alumni')
@section('container_class', 'mx-auto flex w-full max-w-7xl flex-1 items-center justify-center px-4 py-10 sm:px-6 lg:px-8')
@section('inline_errors', '1')

@section('content')
<div class="w-full max-w-md rounded-2xl border border-pka-border bg-white p-6 shadow-sm sm:p-8">
    <div class="mb-6 flex flex-col items-center text-center">
        <span class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-pka-primary font-display text-base font-extrabold text-pka-accent shadow-xs">
            PKA
        </span>
        <h1 class="font-display text-2xl font-extrabold tracking-tight text-pka-ink">Masuk ke Portal</h1>
        <p class="mt-1 text-sm text-pka-muted">Gunakan akun pengelola untuk mengakses panel admin.</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="mb-5 flex items-start gap-2.5 rounded-xl border border-pka-error/25 bg-pka-error-bg px-4 py-3 text-sm text-pka-error-ink">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            <div class="min-w-0">
                <p class="font-semibold">Tidak dapat masuk</p>
                <ul class="mt-0.5 list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="post" action="/login" class="flex flex-col gap-4" x-data="{ showPwd: false }">
        @csrf

        <div class="flex flex-col gap-1.5">
            <label for="login-email" class="text-xs font-semibold tracking-wide text-pka-ink">Email</label>
            <div class="relative flex items-center">
                <span class="pointer-events-none absolute left-3.5 text-pka-muted" aria-hidden="true">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                    </svg>
                </span>
                <input id="login-email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="email"
                       placeholder="nama@domain.test"
                       class="w-full rounded-lg border {{ $errors->has('email') ? 'border-pka-error' : 'border-pka-outline/70' }} bg-white py-2.5 pr-3.5 pl-10 text-sm text-pka-ink placeholder:text-pka-muted/70 transition-colors duration-150 focus:border-pka-primary focus:ring-2 focus:ring-pka-accent/70 focus:outline-none">
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="login-password" class="text-xs font-semibold tracking-wide text-pka-ink">Password</label>
            <div class="relative flex items-center">
                <span class="pointer-events-none absolute left-3.5 text-pka-muted" aria-hidden="true">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </span>
                <input id="login-password"
                       :type="showPwd ? 'text' : 'password'"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan password"
                       class="w-full rounded-lg border {{ $errors->has('password') ? 'border-pka-error' : 'border-pka-outline/70' }} bg-white py-2.5 pr-10 pl-10 text-sm text-pka-ink placeholder:text-pka-muted/70 transition-colors duration-150 focus:border-pka-primary focus:ring-2 focus:ring-pka-accent/70 focus:outline-none">
                <button type="button"
                        @click="showPwd = !showPwd"
                        :aria-label="showPwd ? 'Sembunyikan password' : 'Tampilkan password'"
                        class="absolute right-2.5 rounded-md p-1 text-pka-muted transition-colors hover:text-pka-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
                    <svg x-show="!showPwd" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg x-show="showPwd" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit"
                class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-pka-accent px-5 py-2.5 text-sm font-semibold text-pka-on-accent transition-colors duration-150 hover:bg-pka-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-primary focus-visible:ring-offset-2">
            <span>Masuk</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </button>
    </form>

    <div class="mt-6 border-t border-pka-border/70 pt-4 text-center">
        <a href="/" class="inline-flex items-center gap-1.5 text-xs font-semibold text-pka-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent rounded">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
    </div>
</div>
@endsection
