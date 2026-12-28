@extends('layouts.admin')

@section('title', 'Detail '.$title)

@section('content')
    <div class="flex flex-col gap-6 max-w-4xl">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md text-light-primary">Detail {{ $title }}</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">Data tersimpan pada database portal.</p>
            </div>
            <a href="{{ route($routeName.'.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                <x-icon name="arrow-left" class="w-4 h-4" />
                Kembali ke Daftar
            </a>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xs divide-y divide-light-outline-variant">
            @foreach ($fields as $key => $label)
                @php
                    $value = data_get($record, $key);
                @endphp
                <div class="px-5 py-4 grid grid-cols-1 sm:grid-cols-12 gap-2">
                    <div class="sm:col-span-4 font-label text-label-sm uppercase text-light-on-surface-variant">{{ $label }}</div>
                    <div class="sm:col-span-8 font-body text-body-md text-light-on-surface break-words">
                        @if ($key === $imageField && $value)
                            @php
                                $previewUrl = $media::url((string) $value);
                            @endphp
                            <img src="{{ str_starts_with((string) $previewUrl, 'http') ? $previewUrl : asset($previewUrl) }}" alt="" class="w-32 h-24 rounded object-cover border border-light-outline-variant">
                            <div class="font-mono text-mono-sm text-light-on-surface-variant mt-1">{{ $value }}</div>
                        @elseif (is_bool($value))
                            <x-badge :status="$value ? 'Aktif' : 'Nonaktif'" />
                        @elseif (is_array($value))
                            @if (collect($value)->every(fn ($item): bool => is_scalar($item) || $item === null))
                                {{ implode(', ', $value) ?: '—' }}
                            @else
                                <pre class="font-mono text-mono-sm whitespace-pre-wrap break-words bg-light-surface-container-low p-3 rounded">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            @endif
                        @else
                            {{ filled($value) ? $value : '—' }}
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
