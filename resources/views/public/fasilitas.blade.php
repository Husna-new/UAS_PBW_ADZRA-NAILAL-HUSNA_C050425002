@extends('layouts.public')

@section('title', 'Fasilitas — Portal Politeknik Negeri Banjarmasin')

@section('content')
    @php
        $assetUrl = fn (?string $url): ?string => $url ? (str_starts_with($url, 'http') ? $url : asset($url)) : null;
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full flex flex-col gap-10">
        <div class="flex flex-col gap-2 border-b border-light-outline-variant pb-8">
            <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Sarana Praktik &amp; Pembelajaran</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Fasilitas Kampus</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
                Laboratorium dan bengkel praktik berstandar industri yang mendukung pembelajaran berbasis proyek nyata.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @foreach ($facilities as $facility)
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col h-full">
                    @if ($facility->image_url)
                        <img src="{{ $assetUrl($facility->image_url) }}" alt="{{ $facility->name }}" class="w-full h-52 object-cover" loading="lazy">
                    @endif
                    <div class="p-6 flex flex-col gap-3 flex-1">
                        <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">{{ $facility->category }}</span>
                        <h2 class="font-title text-title-md text-light-primary">{{ $facility->name }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                        <div class="mt-auto pt-4 border-t border-light-outline-variant flex flex-wrap gap-2">
                            @foreach ($facility->highlights ?? [] as $highlight)
                                <span class="px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">{{ $highlight }}</span>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <section class="bg-light-primary text-light-on-primary rounded-md p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex flex-col gap-2">
                <h2 class="font-headline text-headline-md text-light-on-primary">Tertarik Bergabung dengan Program Magang?</h2>
                <p class="font-body text-body-md text-light-primary-container max-w-prose">Jelajahi posisi terbuka dari mitra industri yang memanfaatkan fasilitas dan kurikulum vokasi Poliban.</p>
            </div>
            <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change shrink-0">
                Cari Lowongan Magang
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </section>
    </main>
@endsection
