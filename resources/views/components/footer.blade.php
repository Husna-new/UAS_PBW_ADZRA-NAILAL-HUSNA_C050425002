@props(['links' => []])

@php
    $sistem = $links['sistem_informasi'] ?? [];
    $kemitraan = $links['kemitraan'] ?? [];
@endphp

<footer id="sistem-informasi" class="bg-light-primary text-light-on-primary border-t border-light-tertiary">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="flex flex-col gap-3">
            <div class="font-headline text-title-md text-accent">Politeknik Negeri Banjarmasin</div>
            <p class="font-body text-body-md text-light-primary-container">
                Jl. Brigjen H. Hasan Basri, Kayutangi, Banjarmasin, Kalimantan Selatan 70123.
            </p>
            <span class="font-mono text-mono-sm text-light-primary-container">Telp: (0511) 3305052</span>
        </div>

        <div class="flex flex-col gap-2.5">
            <div class="font-headline text-title-md text-light-on-primary">Sistem Informasi</div>
            @foreach ($sistem as $link)
                <a href="{{ $link['url'] }}" class="font-body text-body-md text-light-primary-container hover:text-accent transition-colors duration-state-change">{{ $link['label'] }}</a>
            @endforeach
        </div>

        <div class="flex flex-col gap-2.5">
            <div class="font-headline text-title-md text-light-on-primary">Kemitraan &amp; Publikasi</div>
            @foreach ($kemitraan as $link)
                <a href="{{ $link['url'] }}" class="font-body text-body-md text-light-primary-container hover:text-accent transition-colors duration-state-change">{{ $link['label'] }}</a>
            @endforeach
        </div>

        <div class="flex flex-col gap-3">
            <div class="font-headline text-title-md text-light-on-primary">Jam Layanan Kemitraan</div>
            <p class="font-body text-body-md text-light-primary-container">Senin – Jumat: 08.00 – 16.00 WITA</p>
            <a href="mailto:humas@poliban.ac.id" class="font-mono text-mono-sm text-accent hover:underline inline-flex items-center gap-1.5">
                <x-icon name="mail" class="w-4 h-4" />
                humas@poliban.ac.id
            </a>
        </div>
    </div>
    <div class="border-t border-light-tertiary py-4 text-center font-body text-label-sm text-light-primary-container">
        © 2026 Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi.
    </div>
</footer>
