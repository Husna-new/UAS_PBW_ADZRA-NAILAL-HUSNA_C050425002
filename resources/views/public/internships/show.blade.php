@extends('layouts.public')

@section('title', $internship->title.' — Lowongan Magang Poliban')

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full flex flex-col gap-8">
        <div class="flex flex-wrap items-center gap-2 font-label text-label-sm text-light-on-surface-variant">
            <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-1 text-light-primary hover:underline">
                <x-icon name="arrow-left" class="w-4 h-4" />
                Kembali ke Lowongan Magang
            </a>
            <span>/</span>
            <span>{{ $internship->partner?->name ?? 'Mitra Industri' }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 sm:p-8 flex flex-col gap-6">
                <header class="flex flex-col gap-4 border-b border-light-outline-variant pb-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-badge :status="$internship->status" />
                        <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">Kuota: {{ $internship->quota }} mahasiswa</span>
                    </div>
                    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">{{ $internship->title }}</h1>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 font-body text-body-md text-light-on-surface-variant">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="business" class="w-4 h-4 text-light-primary" />{{ $internship->partner?->name ?? 'Mitra Industri' }}</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="location" class="w-4 h-4 text-light-primary" />{{ $internship->location }}</span>
                        @if ($internship->duration)
                            <span class="inline-flex items-center gap-1.5"><x-icon name="schedule" class="w-4 h-4 text-light-primary" />Durasi {{ $internship->duration }}</span>
                        @endif
                    </div>
                </header>

                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-light-primary">Deskripsi Posisi</h2>
                    <p class="font-body text-body-lg text-light-on-surface leading-relaxed">{{ $internship->description }}</p>
                </section>

                @if (! empty($internship->requirements))
                    <section class="flex flex-col gap-3">
                        <h2 class="font-headline text-headline-sm text-light-primary">Persyaratan</h2>
                        <ul class="flex flex-col gap-2">
                            @foreach ($internship->requirements as $requirement)
                                <li class="flex items-start gap-2 font-body text-body-md text-light-on-surface">
                                    <x-icon name="check" class="w-5 h-5 text-success shrink-0 mt-0.5" />
                                    <span>{{ $requirement }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if (! empty($internship->benefits))
                    <section class="flex flex-col gap-3">
                        <h2 class="font-headline text-headline-sm text-light-primary">Manfaat &amp; Fasilitas</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($internship->benefits as $benefit)
                                <span class="px-3 py-1.5 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">{{ $benefit }}</span>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Cara Mengajukan</span>
                        <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                            Informasi lamaran dan berkas persyaratan dapat dikonsultasikan melalui Unit Kerja Sama &amp; Hubungan Industri Poliban sebelum batas akhir {{ \App\Support\PortalFormat::formatDate($internship->deadline_date) }}.
                        </p>
                        @if ($internship->contact_email)
                            <a href="mailto:{{ $internship->contact_email }}" class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-light-primary hover:underline mt-1 break-all">
                                <x-icon name="mail" class="w-4 h-4 shrink-0" />
                                {{ $internship->contact_email }}
                            </a>
                        @endif
                    </div>
                    @if ($internship->status !== 'Ditutup' && $internship->apply_url)
                        <a
                            href="{{ $internship->apply_url }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change shrink-0"
                        >
                            Hubungi Panitia Magang
                            <x-icon name="external" class="w-4 h-4" />
                        </a>
                    @elseif ($internship->status === 'Ditutup')
                        <span class="px-5 py-2.5 rounded bg-light-surface-container-high text-light-outline font-label text-label-lg shrink-0">Pendaftaran Ditutup</span>
                    @endif
                </section>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                    <h2 class="font-headline text-headline-sm text-light-primary border-b border-light-outline-variant pb-3">Ringkasan Lowongan</h2>
                    <dl class="flex flex-col gap-3 font-body text-body-md">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-light-on-surface-variant">Mitra</dt>
                            <dd class="font-label text-label-lg text-light-primary text-right">{{ $internship->partner?->name ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-light-on-surface-variant">Jurusan</dt>
                            <dd class="text-light-on-surface text-right">{{ $internship->study_program ?: '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-light-on-surface-variant">Lokasi</dt>
                            <dd class="text-light-on-surface text-right">{{ $internship->location }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-light-on-surface-variant">Durasi</dt>
                            <dd class="text-light-on-surface text-right">{{ $internship->duration ?: '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-light-on-surface-variant">Kuota</dt>
                            <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $internship->quota }} orang</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 pt-3 border-t border-light-outline-variant">
                            <dt class="text-light-on-surface-variant">Batas Akhir</dt>
                            <dd class="font-label text-label-lg text-light-primary tabular-nums">{{ \App\Support\PortalFormat::formatDate($internship->deadline_date) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                    <h2 class="font-headline text-headline-sm text-light-primary border-b border-light-outline-variant pb-3">Lowongan Lainnya</h2>
                    @forelse ($relatedInternships as $related)
                        <a href="{{ route('internships.show', $related->slug) }}" class="group flex flex-col gap-1 pb-4 border-b border-light-outline-variant last:border-b-0 last:pb-0">
                            <span class="font-label text-label-sm text-light-secondary">{{ $related->partner?->name ?? '' }} • {{ $related->location }}</span>
                            <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary group-hover:underline">{{ $related->title }}</h3>
                        </a>
                    @empty
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada lowongan lain.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </main>
@endsection
