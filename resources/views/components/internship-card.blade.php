@props(['internship', 'showPartner' => true])

@php
    $partner = $internship->partner;
@endphp

<article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
    <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between gap-2">
            <x-badge :status="$internship->status" />
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">Kuota: {{ $internship->quota }}</span>
        </div>
        <header class="flex flex-col gap-1">
            <h3 class="font-title text-title-md text-light-primary">
                <a href="{{ route('internships.show', $internship->slug) }}" class="hover:underline">{{ $internship->title }}</a>
            </h3>
            @if ($showPartner && $partner)
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $partner->name }} • {{ $internship->location }}</p>
            @else
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $internship->location }}</p>
            @endif
        </header>
        <p class="font-body text-body-md text-light-on-surface">{{ $internship->summary }}</p>
    </div>
    <footer class="pt-4 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
        <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">Tutup: {{ \App\Support\PortalFormat::formatDate($internship->deadline) }}</span>
        <a
            href="{{ route('internships.show', $internship->slug) }}"
            @class([
                'px-4 py-2 rounded font-label text-label-lg whitespace-nowrap transition-colors duration-state-change',
                'bg-accent text-on-accent hover:bg-light-secondary-container' => $internship->status !== 'Ditutup',
                'bg-light-surface-container-high text-light-outline cursor-not-allowed' => $internship->status === 'Ditutup',
            ])
        >
            {{ $internship->status === 'Ditutup' ? 'Kuota Penuh' : 'Lihat Detail Magang' }}
        </a>
    </footer>
</article>
