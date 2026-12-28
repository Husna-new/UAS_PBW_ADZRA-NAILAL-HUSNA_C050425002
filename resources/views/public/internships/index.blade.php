@extends('layouts.public')

@section('title', 'Lowongan Magang — Portal Politeknik Negeri Banjarmasin')

@section('content')
    <main
        x-data="{ tab: 'lowongan' }"
        class="max-w-7xl mx-auto px-6 lg:px-8 py-12 w-full flex flex-col gap-8"
    >
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-light-outline-variant pb-6">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Direktori Resmi Kemitraan Poliban</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Mitra Industri &amp; Lowongan Magang</h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
                    Telusuri posisi magang aktif berdasarkan jurusan atau kenali profil perusahaan mitra yang bekerja sama dengan Politeknik Negeri Banjarmasin.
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

        <section x-show="tab === 'lowongan'" x-cloak role="tabpanel" class="flex flex-col gap-6">
            <form method="GET" action="{{ route('internships.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5 flex flex-col gap-1.5">
                    <label for="internship-q" class="font-label text-label-sm text-light-on-surface-variant">Kata Kunci</label>
                    <div class="relative flex items-center">
                        <x-icon name="search" class="w-5 h-5 text-light-outline absolute left-3 pointer-events-none" />
                        <input
                            id="internship-q"
                            type="search"
                            name="q"
                            value="{{ $query }}"
                            placeholder="Cari posisi, perusahaan, atau lokasi..."
                            class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container"
                        >
                    </div>
                </div>
                <div class="md:col-span-3 flex flex-col gap-1.5">
                    <label for="filter-jurusan" class="font-label text-label-sm text-light-on-surface-variant">Jurusan Terkait</label>
                    <select id="filter-jurusan" name="jurusan" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                        <option value="">Semua Jurusan</option>
                        @foreach ($studyPrograms as $program)
                            <option value="{{ $program }}" @selected($studyProgram === $program)>{{ $program }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="filter-status" class="font-label text-label-sm text-light-on-surface-variant">Status</label>
                    <select id="filter-status" name="status" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $item)
                            <option value="{{ $item }}" @selected($status === $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-tertiary transition-colors duration-state-change">
                        Terapkan
                    </button>
                    @if ($query !== '' || $status !== '' || $studyProgram !== '')
                        <a href="{{ route('internships.index') }}" class="px-3 py-2.5 rounded border border-light-outline-variant font-label text-label-sm text-light-on-surface-variant hover:border-light-primary whitespace-nowrap">Reset</a>
                    @endif
                </div>
            </form>

            <p class="font-body text-body-md text-light-on-surface-variant">
                Menampilkan {{ count($internships) }} lowongan • {{ $openInternshipCount }} posisi masih terbuka
            </p>

            @if (count($internships) === 0)
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-12 text-center flex flex-col items-center gap-3">
                    <x-icon name="search" class="w-8 h-8 text-light-outline" />
                    <h2 class="font-headline text-headline-sm text-light-primary">Lowongan tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Ubah kata kunci atau filter yang diterapkan.</p>
                    <a href="{{ route('internships.index') }}" class="px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg">Tampilkan Semua Lowongan</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                    @foreach ($internships as $internship)
                        <x-internship-card :internship="$internship" />
                    @endforeach
                </div>
            @endif
        </section>

        <section x-show="tab === 'mitra'" x-cloak role="tabpanel" class="flex flex-col gap-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <p class="font-body text-body-md text-light-on-surface-variant">{{ count($partners) }} perusahaan mitra industri terdaftar dengan nota kesepahaman aktif.</p>
                <a href="{{ route('partners.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                    Halaman Direktori Mitra
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($partners as $partner)
                    <x-partner-card :partner="array_merge($partner, ['open_quota' => \App\Support\PortalData::openQuotaForPartner($partner['slug'])])" />
                @endforeach
            </div>
        </section>
    </main>
@endsection
