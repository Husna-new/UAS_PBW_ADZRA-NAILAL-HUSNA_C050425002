@extends('layouts.public')

@section('title', 'Mitra Industri — Portal Politeknik Negeri Banjarmasin')

@section('content')
    <main
        x-data="{ tab: 'mitra' }"
        class="max-w-7xl mx-auto px-6 lg:px-8 py-12 w-full flex flex-col gap-8"
    >
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-light-outline-variant pb-6">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Direktori Resmi Kemitraan Poliban</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Mitra Industri &amp; Lowongan Magang</h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
                    Kenali perusahaan mitra yang bekerja sama dengan Politeknik Negeri Banjarmasin serta telusuri posisi magang yang tersedia.
                </p>
            </div>

            <div class="inline-flex rounded-md bg-light-surface-container p-1 border border-light-outline-variant self-start" role="tablist" aria-label="Pilihan direktori">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="tab === 'lowongan'"
                    @click="tab = 'lowongan'"
                    :class="tab === 'lowongan' ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-primary'"
                    class="px-4 py-2 rounded font-label text-label-lg transition-colors duration-state-change"
                >Lowongan Magang ({{ count(\App\Support\PortalData::internships()) }})</button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="tab === 'mitra'"
                    @click="tab = 'mitra'"
                    :class="tab === 'mitra' ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-primary'"
                    class="px-4 py-2 rounded font-label text-label-lg transition-colors duration-state-change"
                >Mitra Industri ({{ count($partners) }})</button>
            </div>
        </div>

        <section x-show="tab === 'mitra'" x-cloak role="tabpanel" class="flex flex-col gap-6">
            <div class="flex flex-wrap items-center justify-between gap-4 bg-light-surface-container-low border border-light-outline-variant rounded-md p-5">
                <p class="font-body text-body-md text-light-on-surface-variant">
                    {{ count($partners) }} mitra industri aktif • {{ $openInternshipCount }} kuota magang terbuka
                </p>
                <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                    Lihat Semua Lowongan
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($partners as $partner)
                    <x-partner-card :partner="$partner" />
                @endforeach
            </div>
        </section>

        <section x-show="tab === 'lowongan'" x-cloak role="tabpanel" class="flex flex-col gap-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <p class="font-body text-body-md text-light-on-surface-variant">Posisi magang yang telah diverifikasi oleh Unit Kerja Sama &amp; Hubungan Industri Poliban.</p>
                <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                    Buka Halaman Lowongan &amp; Filter
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach (\App\Support\PortalData::internships() as $internship)
                    <x-internship-card :internship="array_merge($internship, ['partner' => \App\Support\PortalData::partnerBySlug($internship['partner_slug'])])" />
                @endforeach
            </div>
        </section>
    </main>
@endsection
