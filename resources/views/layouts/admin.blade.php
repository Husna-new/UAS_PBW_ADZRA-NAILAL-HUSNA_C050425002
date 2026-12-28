<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Panel pengelolaan Portal Politeknik Negeri Banjarmasin.">
    <title>@yield('title', 'Dashboard Admin') — Portal Poliban</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-background text-light-on-background font-body antialiased min-h-screen" x-data="{ sidebarOpen: false }">
    @php
        $isAdmin = auth()->user()->isAdmin();
        $menu = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ];
        if ($isAdmin) {
            $menu[] = ['group' => 'Kemitraan & Magang'];
            $menu[] = ['label' => 'Mitra Industri', 'url' => route('admin.partners.index'), 'icon' => 'business', 'active' => request()->routeIs('admin.partners.*')];
            $menu[] = ['label' => 'Lowongan Magang', 'url' => route('admin.internships.index'), 'icon' => 'work', 'active' => request()->routeIs('admin.internships.*')];
        }
        $menu[] = ['group' => 'Kelola Konten'];
        $menu[] = ['label' => 'Berita & Pengumuman', 'url' => route('admin.posts.index'), 'icon' => 'description', 'active' => request()->routeIs('admin.posts.*')];
        if ($isAdmin) {
            $menu[] = ['label' => 'Hero Slider', 'url' => route('admin.hero-slides.index'), 'icon' => 'visibility', 'active' => request()->routeIs('admin.hero-slides.*')];
            $menu[] = ['label' => 'Halaman Profil', 'url' => route('admin.pages.index'), 'icon' => 'description', 'active' => request()->routeIs('admin.pages.*')];
            $menu[] = ['label' => 'Program Studi', 'url' => route('admin.study-programs.index'), 'icon' => 'school', 'active' => request()->routeIs('admin.study-programs.*')];
            $menu[] = ['label' => 'Fasilitas', 'url' => route('admin.facilities.index'), 'icon' => 'location', 'active' => request()->routeIs('admin.facilities.*')];
            $menu[] = ['label' => 'Testimoni', 'url' => route('admin.testimonials.index'), 'icon' => 'campaign', 'active' => request()->routeIs('admin.testimonials.*')];
            $menu[] = ['label' => 'Tautan Footer', 'url' => route('admin.site-links.index'), 'icon' => 'external', 'active' => request()->routeIs('admin.site-links.*')];
            $menu[] = ['group' => 'Akun'];
            $menu[] = ['label' => 'Pengguna', 'url' => route('admin.users.index'), 'icon' => 'groups', 'active' => request()->routeIs('admin.users.*')];
        }
    @endphp

    <div class="min-h-screen lg:flex">
        <!-- Backdrop mobile -->
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-light-inverse-surface/60 lg:hidden"
        ></div>

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-40 w-72 bg-light-primary text-light-on-primary flex flex-col transition-transform duration-surface-enter ease-surface-enter lg:static lg:translate-x-0 lg:z-auto"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            aria-label="Menu Admin"
        >
            <div class="px-5 py-5 border-b border-light-tertiary flex items-center justify-between gap-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded bg-accent text-on-accent flex items-center justify-center shrink-0">
                        <x-icon name="school" class="w-6 h-6" />
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md text-light-on-primary leading-tight">Admin Poliban</span>
                        <span class="font-body text-label-sm text-light-primary-container">Portal Kemitraan</span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu" class="lg:hidden p-1.5 rounded text-light-primary-container hover:bg-light-tertiary">
                    <x-icon name="close" class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-1">
                @foreach ($menu as $item)
                    @if (isset($item['group']))
                        <span class="px-3 pt-4 pb-1 font-label text-label-sm uppercase tracking-wider text-light-primary-container/80">{{ $item['group'] }}</span>
                    @else
                        <a
                            href="{{ $item['url'] }}"
                            @click="sidebarOpen = false"
                            @class([
                                'flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change',
                                'bg-accent text-on-accent' => $item['active'],
                                'text-light-primary-container hover:bg-light-tertiary hover:text-light-on-primary' => ! $item['active'],
                            ])
                            @if ($item['active']) aria-current="page" @endif
                        >
                            <x-icon :name="$item['icon']" class="w-5 h-5 shrink-0" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-light-tertiary flex flex-col gap-1">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2 rounded font-label text-label-sm text-light-primary-container hover:bg-light-tertiary hover:text-light-on-primary transition-colors duration-state-change">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Lihat Portal Publik
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2 rounded font-label text-label-sm text-light-primary-container hover:bg-light-tertiary hover:text-light-on-primary transition-colors duration-state-change text-left">
                        <x-icon name="arrow-right" class="w-4 h-4" />
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-light-surface-container-lowest border-b border-light-outline-variant px-5 lg:px-8 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu admin" class="lg:hidden w-10 h-10 rounded border border-light-outline-variant text-light-primary flex items-center justify-center">
                        <x-icon name="menu" class="w-5 h-5" />
                    </button>
                    <div>
                        <p class="font-label text-label-sm text-light-on-surface-variant">Panel Pengelolaan Portal</p>
                        <p class="font-title text-title-md text-light-primary">@yield('title', 'Dashboard')</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="font-label text-label-lg text-light-on-surface">{{ auth()->user()->name }}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant uppercase">{{ auth()->user()->role }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center font-headline text-title-md shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 p-5 lg:p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
