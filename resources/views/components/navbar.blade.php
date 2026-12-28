@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('profil'), 'active' => request()->routeIs('profil')],
        ['label' => 'Mitra & Magang', 'url' => route('internships.index'), 'active' => request()->routeIs('internships.*', 'partners.*')],
        ['label' => 'Berita', 'url' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
        ['label' => 'Program Studi', 'url' => route('program-studi'), 'active' => request()->routeIs('program-studi')],
        ['label' => 'Fasilitas', 'url' => route('fasilitas'), 'active' => request()->routeIs('fasilitas')],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded bg-light-primary flex items-center justify-center text-accent shrink-0">
                <x-icon name="school" class="w-6 h-6" />
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-light-primary leading-tight truncate">Politeknik Negeri Banjarmasin</span>
                <span class="font-body text-label-sm text-light-on-surface-variant hidden sm:block">Portal Kemitraan Industri &amp; Magang</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-7">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    @class([
                        'font-label text-label-lg py-2 transition-colors duration-state-change whitespace-nowrap',
                        'text-light-primary border-b-2 border-accent' => $item['active'],
                        'text-light-on-surface-variant hover:text-light-primary border-b-2 border-transparent' => ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3 shrink-0">
            <a
                href="{{ route('internships.index') }}"
                class="hidden sm:inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change shadow-sm"
            >
                Cari Lowongan
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-navigation"
                aria-label="Buka menu navigasi"
                class="lg:hidden w-11 h-11 rounded border border-light-outline-variant text-light-primary flex items-center justify-center hover:bg-light-surface-container transition-colors duration-state-change"
            >
                <x-icon name="menu" x-show="!open" class="w-5 h-5" />
                <x-icon name="close" x-show="open" x-cloak class="w-5 h-5" />
            </button>
        </div>
    </div>

    <nav
        id="mobile-navigation"
        x-show="open"
        x-cloak
        x-transition:enter="transition duration-surface-enter ease-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition duration-surface-exit ease-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        aria-label="Navigasi Mobile"
        class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    @click="open = false"
                    @class([
                        'px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change',
                        'bg-light-primary-container text-light-on-primary-container' => $item['active'],
                        'text-light-on-surface hover:bg-light-surface-container' => ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
            <a
                href="{{ route('internships.index') }}"
                @click="open = false"
                class="mt-2 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg"
            >
                Cari Lowongan
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </nav>
</header>
