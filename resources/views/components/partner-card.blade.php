@props(['partner'])

@php
    $logoUrl = $partner->logo_url;
@endphp

<article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
    <div class="flex flex-col gap-3">
        <div class="flex items-center gap-3">
            @if ($logoUrl)
                <img src="{{ str_starts_with($logoUrl, 'http') ? $logoUrl : asset($logoUrl) }}" alt="Logo {{ $partner->name }}" class="w-12 h-12 rounded object-contain bg-light-surface-container p-1 shrink-0">
            @else
                <div class="w-12 h-12 rounded bg-light-primary text-accent font-headline text-headline-md flex items-center justify-center shrink-0">
                    {{ $partner->initials }}
                </div>
            @endif
            <div class="flex flex-col gap-1 min-w-0">
                <h3 class="font-title text-title-md text-light-primary leading-snug">{{ $partner->name }}</h3>
                <span class="font-label text-label-sm text-light-secondary">{{ $partner->field }}</span>
            </div>
        </div>
        <p class="font-body text-body-md text-light-on-surface">{{ $partner->description }}</p>
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 font-label text-label-sm text-light-on-surface-variant">
            @if ($partner->location)
                <span class="inline-flex items-center gap-1"><x-icon name="location" class="w-4 h-4" />{{ $partner->location }}</span>
            @endif
            @if ($partner->since)
                <span class="inline-flex items-center gap-1"><x-icon name="calendar" class="w-4 h-4" />Mitra sejak {{ $partner->since }}</span>
            @endif
        </div>
    </div>
    <footer class="pt-4 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
        <span class="font-mono text-mono-sm text-light-on-surface-variant">
            {{ $partner->open_quota }} kuota magang aktif
        </span>
        @if ($partner->website)
            <a
                href="{{ $partner->website }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline"
            >
                Situs Mitra
                <x-icon name="external" class="w-4 h-4" />
            </a>
        @endif
    </footer>
</article>
