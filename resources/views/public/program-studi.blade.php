@extends('layouts.public')

@section('title', 'Program Studi — Portal Politeknik Negeri Banjarmasin')

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full flex flex-col gap-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-light-outline-variant pb-8">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Pendidikan Vokasi Terapan</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Jurusan &amp; Program Studi</h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
                    Program studi jenjang D3 dan D4 yang dirancang bersama mitra industri untuk menghasilkan tenaga terampil siap kerja.
                </p>
            </div>
            <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-tertiary transition-colors duration-state-change shrink-0">
                Lihat Lowongan Terkait
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            @foreach ($studyPrograms as $program)
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-4 h-full">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-mono text-mono-sm text-light-secondary">{{ $program->code }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $program->degree ?: 'D3 & D4' }}</span>
                    </div>
                    <h2 class="font-headline text-headline-sm text-light-primary">{{ $program->name }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                    <div class="mt-auto pt-4 border-t border-light-outline-variant flex flex-wrap gap-2">
                        @foreach ($program->focus ?? [] as $focus)
                            <span class="px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface font-label text-label-sm">{{ $focus }}</span>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>

        <section class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
            <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Mitra Pendukung Program Studi</span>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-3 font-headline text-title-md text-light-primary">
                @foreach ($partners as $partner)
                    <span>{{ $partner->name }}</span>
                @endforeach
            </div>
            <a href="{{ route('partners.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline self-start">
                Lihat Direktori Mitra Industri
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </section>
    </main>
@endsection
