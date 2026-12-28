@props(['internship', 'showPartner' => true])

@php
    $partner = $internship['partner'] ?? \App\Support\PortalData::partnerBySlug($internship['partner_slug']);
@endphp

<article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-4 h-full">
    <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between gap-2">
            <x-badge :status="$internship['status']" />
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">Kuota: {{ $internship['quota'] }}</span>
        </div>
        <header class="flex flex-col gap-1">
            <h3 class="font-title text-title-md text-light-primary">
                <a href="{{ route('internships.show', $internship['slug']) }}" class="hover:underline">{{ $internship['title'] }}</a>
            </h3>
            @if ($showPartner && $partner)
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $partner['name'] }} • {{ $internship['location'] }}</p>
            @else
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $internship['location'] }}</p>
            @endif
        </header>
        <p class="font-body text-body-md text-light-on-surface">{{ $internship['summary'] }}</p>
    </div>
    <footer class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-3">
        <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">Tutup: {{ \App\Support\PortalData::formatDate($internship['deadline']) }}</span>
        <a
            href="{{ route('internships.show', $internship['slug']) }}"
            class="px-4 py-2 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change whitespace-nowrap"
        >
            Lihat Detail Magang
        </a>
    </footer>
</article>
