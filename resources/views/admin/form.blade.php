@extends('layouts.app')

@section('title', ($item->exists ? 'Ubah ' : 'Tambah ') . $config['label'] . ' — Admin')

@php
    $fieldLabels = [
        'title' => 'Judul',
        'body' => 'Isi Konten',
        'image' => 'Gambar',
        'company' => 'Perusahaan',
        'location' => 'Lokasi',
        'deadline' => 'Batas Lamaran',
        'name' => 'Nama',
        'graduation_year' => 'Tahun Lulus',
        'major' => 'Program Studi',
        'position' => 'Jabatan',
        'email' => 'Email',
        'password' => 'Password',
        'role' => 'Peran',
    ];
@endphp

@section('content')
<div class="mx-auto flex w-full max-w-2xl flex-col gap-5">
    <div>
        <a href="{{ route('admin.index', $module) }}"
           class="inline-flex items-center gap-1.5 rounded text-sm font-semibold text-pka-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali ke {{ $config['label'] }}</span>
        </a>
    </div>

    <div class="rounded-2xl border border-pka-border bg-white p-5 shadow-xs sm:p-8">
        <header class="mb-6 border-b border-pka-border pb-4">
            <span class="inline-flex items-center rounded-full bg-pka-surface-variant px-2.5 py-0.5 text-xs font-semibold text-pka-primary">
                {{ $item->exists ? 'Mode Ubah' : 'Mode Tambah' }}
            </span>
            <h1 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-pka-ink">
                {{ $item->exists ? 'Ubah' : 'Tambah' }} {{ $config['label'] }}
            </h1>
        </header>

        <form method="post"
              enctype="multipart/form-data"
              action="{{ $item->exists ? route('admin.update', [$module, $item->id]) : route('admin.store', $module) }}"
              class="flex flex-col gap-5">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            @foreach (array_keys($config['fields']) as $field)
                @php
                    $value = old($field, $item->$field);
                    $label = $fieldLabels[$field] ?? ucwords(str_replace('_', ' ', $field));
                    $inputId = 'field-' . $field;
                    $hasError = $errors->has($field);
                    $inputClass = 'w-full rounded-lg border ' . ($hasError ? 'border-pka-error' : 'border-pka-outline/70') . ' bg-white px-3.5 py-2.5 text-sm text-pka-ink placeholder:text-pka-muted/70 transition-colors duration-150 focus:border-pka-primary focus:ring-2 focus:ring-pka-accent/70 focus:outline-none';
                @endphp

                <div class="flex flex-col gap-1.5">
                    <label for="{{ $inputId }}" class="text-xs font-semibold tracking-wide text-pka-ink">
                        {{ $label }}
                    </label>

                    @if ($field === 'body')
                        <textarea id="{{ $inputId }}"
                                  name="body"
                                  rows="6"
                                  class="{{ $inputClass }} leading-relaxed">{{ $value }}</textarea>
                    @elseif ($field === 'role' || ($module === 'settings' && $field === 'name'))
                        <select id="{{ $inputId }}" name="{{ $field }}" class="{{ $inputClass }}">
                            @foreach ($field === 'role' ? ['editor', 'admin'] : ['sambutan', 'visi', 'misi'] as $o)
                                <option value="{{ $o }}" @selected($value === $o)>{{ ucfirst($o) }}</option>
                            @endforeach
                        </select>
                    @elseif ($field === 'image')
                        @if ($item->exists && $item->image)
                            <div class="mb-1 flex items-center gap-3 rounded-lg border border-pka-border/70 bg-pka-surface-low p-2.5">
                                <img src="{{ Storage::url($item->image) }}" alt="Gambar saat ini" class="h-14 w-20 shrink-0 rounded-md object-cover">
                                <span class="text-xs text-pka-muted">Gambar saat ini. Pilih file baru untuk mengganti.</span>
                            </div>
                        @endif
                        <input id="{{ $inputId }}"
                               name="{{ $field }}"
                               type="file"
                               accept="image/*"
                               class="w-full rounded-lg border {{ $hasError ? 'border-pka-error' : 'border-pka-outline/70' }} bg-white text-sm text-pka-muted file:mr-3 file:rounded-l-lg file:border-0 file:bg-pka-surface-variant file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-pka-primary hover:file:bg-pka-primary hover:file:text-white focus:border-pka-primary focus:ring-2 focus:ring-pka-accent/70 focus:outline-none">
                        <span class="text-xs text-pka-muted">Format gambar, maksimal 2 MB (opsional).</span>
                    @else
                        <input id="{{ $inputId }}"
                               name="{{ $field }}"
                               type="{{ ['password' => 'password', 'deadline' => 'date', 'graduation_year' => 'number', 'email' => 'email'][$field] ?? 'text' }}"
                               @if ($field !== 'password') value="{{ $value }}" @endif
                               class="{{ $inputClass }}">
                        @if ($field === 'password' && $item->exists)
                            <span class="text-xs text-pka-muted">Kosongkan jika tidak ingin mengubah password.</span>
                        @endif
                    @endif

                    @error($field)
                        <p class="text-xs font-medium text-pka-error">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="mt-2 flex flex-col-reverse gap-2.5 border-t border-pka-border pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.index', $module) }}"
                   class="inline-flex items-center justify-center rounded-lg border border-pka-border bg-white px-5 py-2.5 text-sm font-semibold text-pka-ink transition-colors duration-150 hover:border-pka-primary hover:bg-pka-surface-variant">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-pka-primary px-6 py-2.5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-pka-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pka-accent focus-visible:ring-offset-2">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
