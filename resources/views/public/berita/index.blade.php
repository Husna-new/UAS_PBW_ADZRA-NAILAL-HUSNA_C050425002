@extends('layouts.public')

@section('title', 'Daftar Berita — Portal Politeknik Negeri Banjarmasin')

@section('content')
    @php
        $assetUrl = fn (?string $url): ?string => $url ? (str_starts_with($url, 'http') ? $url : asset($url)) : null;
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full flex flex-col gap-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-light-outline-variant pb-8">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Publikasi Resmi Humas Poliban</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Berita &amp; Informasi Kampus</h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
                    Liputan kegiatan kemitraan industri, prestasi mahasiswa vokasi, dan agenda akademik Politeknik Negeri Banjarmasin.
                </p>
            </div>

            <form method="GET" action="{{ route('berita.index') }}" class="w-full md:w-80 flex flex-col gap-1.5">
                <label for="news-search" class="font-label text-label-sm text-light-on-surface-variant">Cari Artikel Berita</label>
                <div class="relative flex items-center">
                    <x-icon name="search" class="w-5 h-5 text-light-outline absolute left-3 pointer-events-none" />
                    <input
                        id="news-search"
                        type="search"
                        name="q"
                        value="{{ $query }}"
                        placeholder="Ketik judul atau topik..."
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container"
                    >
                </div>
            </form>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('berita.index') }}"
                @class([
                    'px-4 py-1.5 rounded-full font-label text-label-sm transition-colors duration-state-change',
                    'bg-light-primary text-light-on-primary' => $category === '',
                    'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:border-light-primary' => $category !== '',
                ])
            >Semua ({{ $totalPosts }})</a>
            @foreach ($categories as $item)
                <a
                    href="{{ route('berita.index', array_filter(['q' => $query, 'kategori' => $item])) }}"
                    @class([
                        'px-4 py-1.5 rounded-full font-label text-label-sm transition-colors duration-state-change',
                        'bg-light-primary text-light-on-primary' => $category === $item,
                        'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:border-light-primary' => $category !== $item,
                    ])
                >{{ $item }}</a>
            @endforeach
        </div>

        @if ($query === '' && $category === '' && $featuredPost)
            <a
                href="{{ route('berita.show', $featuredPost->slug) }}"
                class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12 hover:border-light-primary hover:shadow-md transition-colors duration-state-change"
            >
                <div class="lg:col-span-6">
                    @if ($featuredPost->image_url)
                        <img src="{{ $assetUrl($featuredPost->image_url) }}" alt="{{ $featuredPost->title }}" class="w-full h-72 lg:h-full object-cover">
                    @endif
                </div>
                <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col justify-between gap-4">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">Sorotan Utama</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ \App\Support\PortalFormat::formatDate($featuredPost->date) }}</span>
                        </div>
                        <h2 class="font-headline text-headline-md text-light-primary group-hover:underline">{{ $featuredPost->title }}</h2>
                        <p class="font-body text-body-lg text-light-on-surface-variant">{{ $featuredPost->excerpt }}</p>
                    </div>
                    <div class="flex items-center gap-2 font-label text-label-lg text-light-primary">
                        <span>Baca Selengkapnya</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </div>
                </div>
            </a>
        @endif

        @if ($posts->isEmpty())
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-12 text-center flex flex-col items-center gap-3">
                <x-icon name="search" class="w-8 h-8 text-light-outline" />
                <h2 class="font-headline text-headline-sm text-light-primary">Berita tidak ditemukan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Coba kata kunci atau kategori lain.</p>
                <a href="{{ route('berita.index') }}" class="px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg">Tampilkan Semua Berita</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($posts as $post)
                    <x-news-card :post="$post" />
                @endforeach
            </div>

            <x-pagination :paginator="$posts" />
        @endif
    </main>
@endsection
