<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke Portal Admin Politeknik Negeri Banjarmasin.">
    <title>Masuk Administrator Portal — Poliban</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-background text-light-on-background font-body antialiased">
    <div class="min-h-screen flex flex-col justify-between p-6 lg:p-8">
        <div class="max-w-7xl w-full mx-auto flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:underline transition-colors duration-state-change">
                <x-icon name="arrow-left" class="w-5 h-5" />
                Kembali ke Portal Publik
            </a>
            <span class="font-mono text-mono-sm text-light-on-surface-variant">SSO Kampus • Poliban</span>
        </div>

        <main class="w-full max-w-md mx-auto my-8" x-data="{ showPassword: false }">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-sm p-6 sm:p-8 flex flex-col gap-6">
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="w-14 h-14 rounded-md bg-light-primary flex items-center justify-center text-accent">
                        <x-icon name="admin" class="w-8 h-8" />
                    </div>
                    <div class="flex flex-col gap-1">
                        <h1 class="font-headline text-headline-md text-light-primary">Masuk Administrator Portal</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Kelola berita kampus, data mitra industri, dan lowongan magang Politeknik Negeri Banjarmasin.
                        </p>
                    </div>
                </div>

                @if ($errors->any())
                    <div role="alert" class="rounded border border-light-error bg-light-error-container text-light-on-error-container px-4 py-3 text-body-md">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
                    @csrf

                    <div class="flex flex-col gap-1.5 w-full">
                        <label for="email" class="font-label text-label-lg text-light-on-surface">Email Institusi</label>
                        <div class="relative flex items-center">
                            <x-icon name="mail" class="w-5 h-5 text-light-outline absolute left-3 pointer-events-none" />
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="nama@poliban.ac.id"
                                autocomplete="username"
                                required
                                autofocus
                                class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container"
                            >
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5 w-full">
                        <label for="password" class="font-label text-label-lg text-light-on-surface">Kata Sandi</label>
                        <div class="relative flex items-center">
                            <x-icon name="lock" class="w-5 h-5 text-light-outline absolute left-3 pointer-events-none" />
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                required
                                class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-11 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute right-2.5 p-1 text-light-outline hover:text-light-primary transition-colors duration-state-change"
                            >
                                <x-icon name="visibility" x-show="!showPassword" class="w-5 h-5" />
                                <x-icon name="visibility-off" x-show="showPassword" x-cloak class="w-5 h-5" />
                            </button>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2.5 cursor-pointer pt-1">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary-container"
                        >
                        <span class="font-body text-body-md text-light-on-surface-variant">Pertahankan sesi masuk di perangkat ini</span>
                    </label>

                    <button
                        type="submit"
                        class="mt-2 w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change shadow-sm"
                    >
                        Masuk ke Dashboard
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </button>
                </form>

                <div class="pt-4 border-t border-light-outline-variant flex items-center justify-center gap-2 text-center">
                    <x-icon name="admin" class="w-4 h-4 text-light-primary" />
                    <span class="font-body text-label-sm text-light-on-surface-variant">Akses terbatas untuk staf Humas &amp; Unit Kerja Sama Poliban</span>
                </div>
            </div>
        </main>

        <footer class="text-center font-body text-label-sm text-light-on-surface-variant">
            © {{ date('Y') }} Politeknik Negeri Banjarmasin • Sistem Informasi Portal Kemitraan
        </footer>
    </div>
</body>
</html>
