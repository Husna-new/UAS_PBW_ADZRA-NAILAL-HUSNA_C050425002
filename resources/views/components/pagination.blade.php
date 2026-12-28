@props(['paginator', 'label' => 'berita'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi Halaman" class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-light-outline-variant">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $label }}
        </p>
        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="w-10 h-10 rounded border border-light-outline-variant text-light-outline flex items-center justify-center" aria-disabled="true">
                    <x-icon name="chevron-left" class="w-5 h-5" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="w-10 h-10 rounded border border-light-outline-variant text-light-primary flex items-center justify-center hover:bg-light-surface-container transition-colors duration-state-change">
                    <x-icon name="chevron-left" class="w-5 h-5" />
                </a>
            @endif

            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="w-10 h-10 rounded bg-light-primary text-light-on-primary font-label text-label-lg flex items-center justify-center">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="w-10 h-10 rounded border border-light-outline-variant text-light-on-surface font-label text-label-lg flex items-center justify-center hover:bg-light-surface-container transition-colors duration-state-change">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="w-10 h-10 rounded border border-light-outline-variant text-light-primary flex items-center justify-center hover:bg-light-surface-container transition-colors duration-state-change">
                    <x-icon name="chevron-right" class="w-5 h-5" />
                </a>
            @else
                <span class="w-10 h-10 rounded border border-light-outline-variant text-light-outline flex items-center justify-center" aria-disabled="true">
                    <x-icon name="chevron-right" class="w-5 h-5" />
                </span>
            @endif
        </div>
    </nav>
@endif
