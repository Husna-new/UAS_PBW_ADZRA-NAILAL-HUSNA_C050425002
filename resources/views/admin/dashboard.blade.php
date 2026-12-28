@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-md text-light-primary">Dashboard Ringkasan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Pemantauan {{ $isAdmin ? 'kemitraan industri, lowongan magang, dan publikasi berita kampus' : 'berita dan pengumuman kampus' }}.
            </p>
        </div>

        <section aria-label="Ringkasan data" class="grid grid-cols-1 sm:grid-cols-2 {{ $isAdmin ? 'xl:grid-cols-4' : 'xl:grid-cols-2' }} gap-4">
            @foreach ($stats as $stat)
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 flex flex-col gap-2 shadow-xs">
                    <span class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant">{{ $stat['label'] }}</span>
                    <span class="font-headline text-headline-lg text-light-primary">{{ $stat['value'] }}</span>
                    <span class="font-body text-label-sm text-light-on-surface-variant">{{ $stat['hint'] }}</span>
                </div>
            @endforeach
        </section>

        <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 shadow-xs flex flex-col gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-headline text-headline-sm text-light-primary">Berita &amp; Pengumuman Terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Kelola</a>
            </div>

            @forelse ($recentPosts as $post)
                <div class="flex flex-wrap items-center justify-between gap-2 py-3 border-t border-light-outline-variant first:border-t-0 first:pt-0">
                    <div class="flex flex-col gap-1 min-w-0">
                        <span class="font-title text-title-md text-light-on-surface break-words">{{ $post->title }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant uppercase">{{ $post->type }}</span>
                    </div>
                    <span class="font-mono text-mono-sm text-light-on-surface-variant shrink-0">
                        {{ $post->published_at?->format('d M Y') ?? '—' }}
                    </span>
                </div>
            @empty
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita atau pengumuman.</p>
            @endforelse
        </section>

        @if ($isAdmin)
            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 shadow-xs flex flex-col gap-4">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-headline text-headline-sm text-light-primary">Lowongan Magang Terbaru</h2>
                    <a href="{{ route('admin.internships.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Kelola</a>
                </div>

                @forelse ($recentInternships as $internship)
                    <div class="flex flex-wrap items-center justify-between gap-2 py-3 border-t border-light-outline-variant first:border-t-0 first:pt-0">
                        <div class="flex flex-col gap-1 min-w-0">
                            <span class="font-title text-title-md text-light-on-surface break-words">{{ $internship->title }}</span>
                            <span class="font-body text-label-sm text-light-on-surface-variant">{{ $internship->partner?->name }}</span>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <x-badge :status="$internship->status" />
                            <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $internship->deadline?->format('d M Y') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada lowongan magang.</p>
                @endforelse
            </section>
        @endif
    </div>
@endsection
