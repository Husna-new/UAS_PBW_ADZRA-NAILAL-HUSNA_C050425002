@extends('layouts.public')

@section('title', 'Beranda — Portal Politeknik Negeri Banjarmasin')

@section('content')
    @php
        $assetUrl = fn (?string $url): ?string => $url ? (str_starts_with($url, 'http') ? $url : asset($url)) : null;
    @endphp

    <!-- 1. Hero Slider (Alpine.js) -->
    @if ($slides->isNotEmpty())
        <section
            x-data="{
                current: 0,
                total: {{ max(1, $slides->count()) }},
                timer: null,
                init() {
                    if (this.total > 1) this.start();
                },
                start() {
                    this.timer = setInterval(() => this.next(), 7000);
                },
                stop() {
                    clearInterval(this.timer);
                },
                goTo(index) {
                    this.current = index;
                    this.stop();
                    if (this.total > 1) this.start();
                },
                next() {
                    this.current = (this.current + 1) % this.total;
                },
                prev() {
                    this.current = (this.current - 1 + this.total) % this.total;
                },
            }"
            @mouseenter="stop()"
            @mouseleave="start()"
            aria-label="Sorotan Utama"
            class="relative bg-light-primary text-light-on-primary overflow-hidden"
        >
            @foreach ($slides as $index => $slide)
                <div
                    x-show="current === {{ $index }}"
                    x-cloak
                    x-transition:enter="transition duration-surface-enter ease-surface-enter"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="relative min-h-[500px] flex items-center"
                >
                    @if ($slide->image_url)
                        <img src="{{ $assetUrl($slide->image_url) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30">
                    @endif
                    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 w-full grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                        <div @class([
                            'flex flex-col gap-5',
                            'lg:col-span-7' => ! empty($slide->stats),
                            'lg:col-span-8' => empty($slide->stats),
                        ])>
                            @if ($slide->eyebrow)
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm self-start">
                                    {{ $slide->eyebrow }}
                                </span>
                            @endif
                            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                                {{ $slide->title }}
                            </h1>
                            <p class="font-body text-body-lg text-light-primary-container max-w-prose text-pretty">
                                {{ $slide->description }}
                            </p>
                            <div class="flex flex-wrap items-center gap-4 pt-2">
                                @if ($slide->primary_cta_url)
                                    <a
                                        href="{{ $slide->primary_cta_url }}"
                                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change shadow-sm"
                                    >
                                        {{ $slide->primary_cta_label ?: 'Selengkapnya' }}
                                        <x-icon name="arrow-right" class="w-4 h-4" />
                                    </a>
                                @endif
                                @if ($slide->secondary_cta_url)
                                    <a
                                        href="{{ $slide->secondary_cta_url }}"
                                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded border border-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-tertiary transition-colors duration-state-change"
                                    >
                                        {{ $slide->secondary_cta_label ?: 'Lihat Detail' }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if (! empty($slide->stats))
                            <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                                @foreach ($slide->stats as $stat)
                                    <div @class([
                                        'rounded-md p-5 shadow-md flex flex-col gap-1',
                                        'bg-accent text-on-accent' => $loop->last,
                                        'bg-light-surface-container-lowest text-light-on-surface' => ! $loop->last,
                                    ])>
                                        <span class="font-headline text-headline-lg tabular-nums">{{ $stat['value'] }}</span>
                                        <span class="font-label text-label-sm {{ $loop->last ? '' : 'text-light-on-surface-variant' }}">{{ $stat['label'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6 flex items-center justify-between relative z-20">
                <div class="flex items-center gap-2">
                    @foreach ($slides as $index => $slide)
                        <button
                            type="button"
                            @click="goTo({{ $index }})"
                            :aria-label="'Slide ' + {{ $index + 1 }}"
                            :aria-current="current === {{ $index }} ? 'true' : 'false'"
                            :class="current === {{ $index }} ? 'w-8 bg-accent' : 'w-3 bg-light-primary-container opacity-60 hover:opacity-100'"
                            class="h-2 rounded-full transition-all duration-state-change"
                        ></button>
                    @endforeach
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="w-9 h-9 rounded border border-light-primary-container text-light-on-primary flex items-center justify-center hover:bg-light-tertiary transition-colors duration-state-change">
                        <x-icon name="chevron-left" class="w-5 h-5" />
                    </button>
                    <button type="button" @click="next()" aria-label="Slide berikutnya" class="w-9 h-9 rounded border border-light-primary-container text-light-on-primary flex items-center justify-center hover:bg-light-tertiary transition-colors duration-state-change">
                        <x-icon name="chevron-right" class="w-5 h-5" />
                    </button>
                </div>
            </div>
        </section>
    @endif

    <!-- 2. Mitra Industri & Lowongan Magang -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-section">
        <x-section-heading
            eyebrow="Fokus Utama Portal"
            title="Lowongan Magang & Mitra Industri"
            description="Peluang penempatan magang aktif yang telah diverifikasi oleh Unit Kerja Sama dan Hubungan Industri Poliban."
            actionLabel="Lihat Semua Lowongan"
            :actionUrl="route('internships.index')"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach ($featuredInternships as $internship)
                <x-internship-card :internship="$internship" />
            @endforeach
        </div>

        <div class="mt-8 bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Mitra Industri Terdaftar: {{ $partnerCount }} Perusahaan</span>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 font-headline text-title-md text-light-primary">
                    @foreach ($partners->take(5) as $partner)
                        <span>{{ $partner->name }}</span>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('partners.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline shrink-0">
                Direktori Mitra
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </section>

    <!-- 3. Sambutan Pimpinan -->
    <section class="bg-light-surface-container-low border-y border-light-outline-variant py-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-4">
                <div class="bg-light-surface-container-lowest p-3 rounded-md border border-light-outline-variant shadow-sm max-w-sm mx-auto">
                    @if ($director['image_url'])
                        <img src="{{ $assetUrl($director['image_url']) }}" alt="{{ $director['name'] }} — {{ $director['title'] }}" class="w-full aspect-[3/4] object-cover rounded">
                    @endif
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-5">
                <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Sambutan Pimpinan</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">{{ $director['heading'] }}</h2>
                <blockquote class="font-body text-body-lg text-light-on-surface leading-relaxed max-w-prose text-pretty">{{ $director['quote'] }}</blockquote>
                <div class="pt-2 flex flex-col gap-0.5">
                    <span class="font-headline text-title-md text-light-primary">{{ $director['name'] }}</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">{{ $director['title'] }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Berita & Pengumuman -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 flex flex-col gap-6">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Kabar Kampus</span>
                        <h2 class="font-headline text-headline-lg text-light-primary">Berita Terkini</h2>
                    </div>
                    <a href="{{ route('berita.index') }}" class="font-label text-label-lg text-light-primary hover:underline flex items-center gap-1 shrink-0">
                        Semua Berita
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-6">
                <div>
                    <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Informasi Resmi</span>
                    <h2 class="font-headline text-headline-lg text-light-primary">Pengumuman</h2>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                    @forelse ($announcements as $item)
                        <div class="p-5 flex flex-col gap-2">
                            <div class="flex items-center gap-2">
                                @if ($loop->first)
                                    <span role="status" aria-label="Pengumuman baru" class="inline-block w-2.5 h-2.5 rounded-full bg-accent"></span>
                                @endif
                                <span class="font-label text-label-sm {{ $loop->first ? 'text-light-primary' : 'text-light-on-surface-variant' }} tabular-nums">
                                    {{ \App\Support\PortalFormat::formatDate($item->published_at) }}
                                </span>
                            </div>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $item->title }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item->excerpt }}</p>
                        </div>
                    @empty
                        <div class="p-5 font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman aktif.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Program Studi & Fasilitas -->
    <section id="program-studi" class="bg-light-surface-container-low border-t border-light-outline-variant py-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-12">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Pendidikan Vokasi</span>
                    <h2 class="font-headline text-headline-lg text-light-primary mt-1">Jurusan &amp; Program Studi Unggulan</h2>
                </div>
                <a href="{{ route('program-studi') }}" class="font-label text-label-lg text-light-primary hover:underline flex items-center gap-1">
                    Semua Program Studi
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($studyPrograms as $program)
                    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-2">
                        <span class="font-mono text-mono-sm text-light-secondary">{{ $program->code }}</span>
                        <h3 class="font-title text-title-md text-light-primary">{{ $program->name }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                    </div>
                @endforeach
            </div>

            @if ($featuredFacility)
                <div id="fasilitas" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center">
                    <div class="lg:col-span-6">
                        @if ($featuredFacility->image_url)
                            <img src="{{ $assetUrl($featuredFacility->image_url) }}" alt="{{ $featuredFacility->name }}" class="w-full h-72 lg:h-80 object-cover" loading="lazy">
                        @endif
                    </div>
                    <div class="lg:col-span-6 p-6 lg:p-8 flex flex-col gap-4">
                        <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Fasilitas Terstandar Industri</span>
                        <h3 class="font-headline text-headline-md text-light-primary">{{ $featuredFacility->name }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $featuredFacility->description }}</p>
                        <div class="flex flex-wrap gap-3 pt-1">
                            @foreach ($featuredFacility->highlights ?? [] as $highlight)
                                <span class="px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">{{ $highlight }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('fasilitas') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline self-start pt-1">
                            Lihat Semua Fasilitas
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- 6. Testimoni Mitra & Alumni -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-section">
        <div class="mb-8">
            <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Suara Mitra &amp; Alumni</span>
            <h2 class="font-headline text-headline-lg text-light-primary mt-1">Dampak Nyata Program Magang</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            @foreach ($testimonials as $testimonial)
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col justify-between gap-4">
                    <p class="font-body text-body-lg text-light-on-surface italic">{{ $testimonial->quote }}</p>
                    <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="font-title text-title-md text-light-primary">{{ $testimonial->name }}</div>
                            <div class="font-body text-body-md text-light-on-surface-variant">{{ $testimonial->role }}</div>
                        </div>
                        @if ($testimonial->badge)
                            <span class="px-2.5 py-1 rounded-full font-label text-label-sm {{ $testimonial->badge_class ?: 'bg-light-surface-container text-light-on-surface' }}">{{ $testimonial->badge }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
