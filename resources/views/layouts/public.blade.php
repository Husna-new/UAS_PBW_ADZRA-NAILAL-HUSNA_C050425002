<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal resmi Politeknik Negeri Banjarmasin: informasi kampus, mitra industri, dan lowongan magang.">
    <title>@yield('title', 'Portal Politeknik Negeri Banjarmasin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-background text-light-on-background font-body antialiased min-h-screen flex flex-col">
    <div class="min-h-screen flex flex-col">
        <!-- Top Utility Bar -->
        <div class="bg-light-primary text-light-on-primary border-b border-light-tertiary">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                <span class="font-label text-label-sm flex items-center gap-1.5 min-w-0">
                    <x-icon name="campaign" class="w-4 h-4 text-accent shrink-0" />
                    <span class="break-words">{{ $announcement ?? 'Portal Kemitraan Industri & Magang Poliban' }}</span>
                </span>
                <div class="hidden sm:flex items-center gap-5 shrink-0">
                    <a href="#sistem-informasi" class="font-label text-label-sm hover:text-accent transition-colors duration-state-change">SIAKAD</a>
                    <a href="{{ route('internships.index') }}" class="font-label text-label-sm hover:text-accent transition-colors duration-state-change">SIMAGANG</a>
                    <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="font-label text-label-sm text-accent hover:underline inline-flex items-center gap-1">
                        <x-icon name="admin" class="w-4 h-4" />
                        Portal Admin
                    </a>
                </div>
            </div>
        </div>

        <x-navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        <x-footer :links="$footerLinks ?? []" />
    </div>
</body>
</html>
