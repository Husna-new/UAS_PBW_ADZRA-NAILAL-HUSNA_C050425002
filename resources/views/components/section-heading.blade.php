@props(['eyebrow' => null, 'title', 'description' => null, 'actionLabel' => null, 'actionUrl' => null])

<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
    <div class="flex flex-col gap-2">
        @if ($eyebrow)
            <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-headline-lg text-light-primary">{{ $title }}</h2>
        @if ($description)
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">{{ $description }}</p>
        @endif
    </div>
    @if ($actionLabel && $actionUrl)
        <a
            href="{{ $actionUrl }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-tertiary transition-colors duration-state-change"
        >
            {{ $actionLabel }}
            <x-icon name="arrow-right" class="w-4 h-4" />
        </a>
    @endif
</div>
