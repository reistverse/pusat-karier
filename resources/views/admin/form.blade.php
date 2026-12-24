@extends('layouts.app')
@section('content')
<form method="post" enctype="multipart/form-data" class="grid max-w-2xl gap-3"
      action="{{ $item->exists ? route('admin.update', [$module, $item->id]) : route('admin.store', $module) }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <h1 class="text-2xl font-bold">{{ $config['label'] }}</h1>
    @foreach (array_keys($config['fields']) as $field)
        @php($value = old($field, $item->$field))
        <label class="capitalize">{{ str_replace('_', ' ', $field) }}
            @if ($field === 'body')
                <textarea name="body" rows="6" class="w-full rounded border bg-white p-2">{{ $value }}</textarea>
            @elseif ($field === 'role' || ($module === 'settings' && $field === 'name'))
                <select name="{{ $field }}" class="w-full rounded border bg-white p-2">
                    @foreach ($field === 'role' ? ['editor', 'admin'] : ['sambutan', 'visi', 'misi'] as $o)<option @selected($value === $o)>{{ $o }}</option>@endforeach
                </select>
            @else
                <input name="{{ $field }}" class="w-full rounded border bg-white p-2"
                    type="{{ ['image' => 'file', 'password' => 'password', 'deadline' => 'date', 'graduation_year' => 'number', 'email' => 'email'][$field] ?? 'text' }}"
                    @if (! in_array($field, ['image', 'password'])) value="{{ $value }}" @endif>
            @endif
        </label>
    @endforeach
    <button class="rounded bg-teal-800 p-2 text-white">Simpan</button>
</form>
@endsection
