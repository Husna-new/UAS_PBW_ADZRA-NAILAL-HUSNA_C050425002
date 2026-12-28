@extends('layouts.public')

@section('title', 'Profil — Portal Politeknik Negeri Banjarmasin')

@section('content')
    @php
        $assetUrl = fn (?string $url): ?string => $url ? (str_starts_with($url, 'http') ? $url : asset($url)) : null;
    @endphp

    <section aria-label="Profil Institusi" class="relative bg-light-primary text-light-on-primary overflow-hidden">
        @if ($director['image_url'])
            <img src="{{ $assetUrl($director['image_url']) }}" alt="Kampus Politeknik Negeri Banjarmasin" class="absolute inset-0 w-full h-full object-cover opacity-25">
        @endif
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-8 flex flex-col gap-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm self-start">Profil Institusi</span>
                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-balance">Politeknik Negeri Banjarmasin</h1>
                <p class="font-body text-body-lg text-light-primary-container max-w-prose text-pretty">
                    {{ $profile['description'] }}
                </p>
            </div>
            <div class="lg:col-span-4 grid grid-cols-3 lg:grid-cols-1 gap-4">
                @foreach ($profile['facts'] as $fact)
                    <div class="bg-light-tertiary/80 border border-light-primary-container/20 rounded-md p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <span class="font-body text-body-md text-light-primary-container">{{ $fact['label'] }}</span>
                        <span class="font-headline text-headline-sm sm:text-headline-md text-accent tabular-nums">{{ $fact['value'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section aria-label="Visi dan Misi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-section flex flex-col gap-10">
        <div class="flex flex-col gap-2 max-w-2xl">
            <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Arah &amp; Komitmen Institusi</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Visi dan Misi Politeknik Negeri Banjarmasin</h2>
            <p class="font-body text-body-lg text-light-on-surface-variant">
                Landasan penyelenggaraan pendidikan vokasi yang selaras dengan kebutuhan tenaga kerja terampil di tingkat regional maupun nasional.
            </p>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant border-l-4 border-l-accent rounded-md p-6 sm:p-8 shadow-sm flex flex-col gap-3">
            <div class="flex items-center gap-2.5">
                <x-icon name="visibility" class="w-6 h-6 text-light-secondary" />
                <h3 class="font-headline text-headline-md text-light-primary">Visi Institusi</h3>
            </div>
            <p class="font-headline text-headline-sm text-light-on-surface leading-relaxed max-w-4xl">{{ $profile['vision'] }}</p>
        </div>

        <div class="flex flex-col gap-5">
            <div class="flex items-center gap-2.5">
                <x-icon name="flag" class="w-6 h-6 text-light-primary" />
                <h3 class="font-headline text-headline-md text-light-primary">Misi Institusi</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($profile['missions'] as $index => $mission)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 shadow-sm flex gap-4">
                        <div class="w-10 h-10 rounded bg-light-primary text-accent font-headline text-title-md flex items-center justify-center shrink-0">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <h4 class="font-title text-title-md text-light-primary">{{ $mission['title'] }}</h4>
                            @if (! empty($mission['description']))
                                <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed">{{ $mission['description'] }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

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

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-section">
        <x-section-heading
            eyebrow="Jejaring Strategis"
            title="Kemitraan & Program Studi"
            description="Poliban terus memperluas kolaborasi dengan mitra industri untuk mendukung pembelajaran vokasi dan penyerapan lulusan."
        />
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-2">
                <x-icon name="business" class="w-6 h-6 text-light-secondary" />
                <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $partnerCount }}</span>
                <span class="font-body text-body-md text-light-on-surface-variant">Mitra industri terdaftar di portal</span>
            </div>
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-2">
                <x-icon name="school" class="w-6 h-6 text-light-secondary" />
                <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $studyProgramCount }}</span>
                <span class="font-body text-body-md text-light-on-surface-variant">Jurusan vokasi unggulan D3 &amp; D4</span>
            </div>
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-2">
                <x-icon name="work" class="w-6 h-6 text-light-secondary" />
                <span class="font-headline text-headline-lg text-light-primary">Link &amp; Match</span>
                <span class="font-body text-body-md text-light-on-surface-variant">Kurikulum terselaraskan dengan kebutuhan industri</span>
            </div>
        </div>
    </section>
@endsection
