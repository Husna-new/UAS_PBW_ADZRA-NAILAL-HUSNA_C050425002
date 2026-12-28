@extends('layouts.public')

@section('title', $post->title.' — Portal Politeknik Negeri Banjarmasin')

@section('content')
    @php
        $assetUrl = fn (?string $url): ?string => $url ? (str_starts_with($url, 'http') ? $url : asset($url)) : null;
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
        <div class="mb-6 flex items-center gap-2 font-label text-label-sm text-light-on-surface-variant">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1 text-light-primary hover:underline">
                <x-icon name="arrow-left" class="w-4 h-4" />
                Kembali ke Daftar Berita
            </a>
            <span>/</span>
            <span>{{ $post->category ?: 'Informasi' }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 sm:p-8 flex flex-col gap-6">
                <header class="flex flex-col gap-4 border-b border-light-outline-variant pb-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">{{ $post->category ?: 'Informasi' }}</span>
                        <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">{{ \App\Support\PortalFormat::formatDate($post->date) }}</span>
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">{{ $post->title }}</h1>

                    <div class="flex items-center justify-between flex-wrap gap-3 text-body-md text-light-on-surface-variant">
                        <span class="flex items-center gap-2">
                            <x-icon name="edit-note" class="w-5 h-5 text-light-primary" />
                            Oleh: {{ $post->author?->name ?? 'Tim Humas & Kerja Sama Poliban' }}
                        </span>
                        <span class="font-mono text-mono-sm">Waktu baca: {{ $post->reading_time }}</span>
                    </div>
                </header>

                @if ($post->image_url)
                    <figure class="flex flex-col gap-2">
                        <img src="{{ $assetUrl($post->image_url) }}" alt="{{ $post->title }}" class="w-full h-64 sm:h-80 object-cover rounded">
                        @if ($post->excerpt)
                            <figcaption class="font-body text-label-sm text-light-on-surface-variant">{{ $post->excerpt }}</figcaption>
                        @endif
                    </figure>
                @endif

                <div class="flex flex-col gap-5 font-body text-body-lg text-light-on-surface max-w-prose">
                    @foreach ($post->body_blocks as $block)
                        @if ($block['type'] === 'heading')
                            <h2 class="font-headline text-headline-sm text-light-primary pt-2">{{ $block['text'] }}</h2>
                        @else
                            <p class="text-pretty">{!! $block['text'] !!}</p>
                        @endif
                    @endforeach
                </div>

                <div class="mt-4 pt-6 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-4 bg-light-surface-container-low p-5 rounded">
                    <div>
                        <div class="font-title text-title-md text-light-primary">Tertarik Mengikuti Program Magang Ini?</div>
                        <div class="font-body text-body-md text-light-on-surface-variant">Lihat posisi yang tersedia dan informasi pengajuan sebelum tenggat waktu.</div>
                    </div>
                    <a href="{{ route('internships.index') }}" class="px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                        Lihat Lowongan Terkait
                    </a>
                </div>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                    <h2 class="font-headline text-headline-sm text-light-primary border-b border-light-outline-variant pb-3">Berita Terkait</h2>
                    @forelse ($relatedPosts as $related)
                        <a href="{{ route('berita.show', $related->slug) }}" class="group flex flex-col gap-1 pb-4 border-b border-light-outline-variant last:border-b-0 last:pb-0">
                            <span class="font-label text-label-sm text-light-secondary">{{ $related->category }} • {{ \App\Support\PortalFormat::formatDate($related->date) }}</span>
                            <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary group-hover:underline">{{ $related->title }}</h3>
                        </a>
                    @empty
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita terkait.</p>
                    @endforelse
                </div>

                <div class="bg-light-primary text-light-on-primary rounded-md p-6 flex flex-col gap-3">
                    <h2 class="font-headline text-headline-sm text-light-on-primary">Direktori Mitra Industri</h2>
                    <p class="font-body text-body-md text-light-primary-container">Kenali perusahaan mitra yang berkolaborasi dengan Poliban dalam program magang dan penyelarasan kurikulum.</p>
                    <a href="{{ route('partners.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-accent hover:underline self-start">
                        Lihat Daftar Mitra
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>
            </aside>
        </div>
    </main>
@endsection
