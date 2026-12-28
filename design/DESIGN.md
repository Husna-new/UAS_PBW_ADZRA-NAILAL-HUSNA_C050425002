---
name: "Portal Poliban — Design System"
description: "Sistem desain resmi, modern, dan bersih untuk portal Politeknik Negeri Banjarmasin dengan fokus pada mitra industri dan lowongan magang."
---

## Overview

Portal Politeknik Negeri Banjarmasin (Poliban) dirancang dengan karakter **resmi, modern, dan bersih**. Sistem ini memadukan wibawa institusi pendidikan tinggi vokasi dengan kejelasan informasi karier dan kemitraan industri.

Audiens utama portal ini meliputi mahasiswa yang mencari peluang magang, mitra industri yang berkolaborasi dalam rekrutmen dan riset terapan, masyarakat umum yang mengikuti berita kampus, serta administrator portal yang mengelola publikasi dan data kemitraan.

Gaya visual yang digunakan adalah **Corporate / Modern**: tata letak berbasis grid yang terstruktur, ruang putih yang lega pada latar putih gading, tipografi yang tegas dan mudah dipindai, serta hierarki warna yang memusatkan perhatian pada aksi utama dan status penting.

## Colors

Palet warna berakar pada identitas institusional yang berwibawa dan hangat:

- **Deep Slate Blue (`primary`):** Warna utama untuk navigasi, tajuk penting, sidebar admin, dan elemen struktural resmi.
- **Putih Gading (`background`, `surface`):** Latar belakang bersih dan hangat yang memberi kenyamanan membaca jangka panjang tanpa terasa steril.
- **Kuning Emas (`accent`, `secondary-container`):** Aksen khusus untuk tombol aksi utama (CTA) dan sorotan status penting seperti lowongan dibuka, tenggat waktu, atau pengumuman prioritas.
- **Warna Semantik:** Digunakan secara eksklusif untuk menyampaikan status sistem (sukses, peringatan, galat) dan tidak pernah dipakai sebagai hiasan semata.

```yaml
colors:
  accent: "#F5B727"
  on-accent: "#181C22"
  success: "#166534"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#9A3412"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#1E3A5F"
    on-primary: "#FFFFFF"
    primary-container: "#D5E3FF"
    on-primary-container: "#001C3B"
    secondary: "#7C5800"
    on-secondary: "#FFFFFF"
    secondary-container: "#FDBF40"
    on-secondary-container: "#271900"
    tertiary: "#2D486D"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#EBF1FF"
    on-tertiary-container: "#133155"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#410002"
    background: "#FAF9F4"
    on-background: "#181C22"
    surface: "#FAF9F4"
    surface-dim: "#E2DFD5"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F3F1EA"
    surface-container: "#EBE8DF"
    surface-container-high: "#E2DFD5"
    surface-container-highest: "#D8D4C8"
    on-surface: "#181C22"
    surface-variant: "#E0E2EB"
    on-surface-variant: "#43474E"
    outline: "#6E737D"
    outline-variant: "#C4C6CF"
    inverse-surface: "#1E293B"
    inverse-on-surface: "#F1F0F4"
    inverse-primary: "#ADC8F5"
```

## Typography

Sistem tipografi memadukan **Radio Canada Big** untuk judul yang tegas dan berwibawa, **Red Hat Text** untuk teks isi dan tabel yang jernih pada ukuran kecil maupun besar, serta **Source Code Pro** untuk kode program studi, NIP, dan angka referensi.

Setiap level di atas `32px` dilengkapi varian `-mobile` untuk menjaga keterbacaan di layar sempit. Angka metrik, tanggal, dan kolom tabel selalu menggunakan `tabular-nums`.

```yaml
typography:
  display-lg:
    fontFamily: "Radio Canada Big"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Radio Canada Big"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Radio Canada Big"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Radio Canada Big"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Radio Canada Big"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Radio Canada Big"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Radio Canada Big"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Red Hat Text"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Red Hat Text"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Red Hat Text"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Red Hat Text"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak portal publik menggunakan **Fixed-Max-Width Grid** 12 kolom dengan lebar maksimum `1280px` (margin samping `24px` pada tablet/mobile dan `32px` pada desktop). Halaman dashboard admin menggunakan tata letak **Sidebar Persisten** selebar `260px` dengan area konten utama yang fleksibel.

Skala jarak berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal yang teratur antara komponen dan antar-bagian halaman.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 32px
```

## Elevation & Depth

Hierarki permukaan menggunakan **Tonal Layers** (perbedaan tingkat warna permukaan dari putih gading `#FAF9F4` ke putih bersih `#FFFFFF` untuk kartu dan panel) dipadukan dengan **Low-contrast Outlines** (`outline-variant` `#C4C6CF`). Bayangan hanya digunakan secara halus pada elemen mengambang seperti dropdown, header lengket, dan kartu hero yang menonjol, tanpa bayangan berat atau efek blur berlebihan.

## Shapes

Bahasa bentuk memadukan ketegasan institusional dengan keramahan modern: sudut membulat `8px` (`DEFAULT`) untuk tombol dan input, `12px` (`md`) untuk kartu konten dan tabel admin, serta `9999px` (`full`) untuk lencana status (pill badge). Elemen bersarang selalu menurunkan radius sudutnya agar sejajar secara visual.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat, terukur, dan fungsional: perpindahan status tombol dan tautan berlangsung seketika (`100ms`), sedangkan transisi slide hero atau panel muncul dengan perlambatan halus (`250ms`). Hanya properti `transform`, `opacity`, dan warna yang dianimasikan, dengan menghormati preferensi `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada suara:** Formal-komunikatif, informatif, dan lugas. Menghindari jargon pemasaran yang berlebihan; mengutamakan kejelasan syarat, jadwal, dan tautan aksi.
- **Kapitalisasi:** *Title Case* untuk nama jurusan, judul navigasi, dan nama perusahaan mitra; *Sentence case* untuk judul berita, paragraf deskripsi, dan label formulir.
- **Label tombol:** Menggunakan kata kerja spesifik seperti *Lamar Magang*, *Simpan Perubahan*, *Terbitkan Berita*, bukan label generik seperti *Kirim* atau *OK*.
- **Format data:** Tanggal menggunakan format Indonesia (`24 Des 2026`), kuota dan jumlah pelamar menggunakan angka bulat dengan pemisah ribuan titik (`1.240`).

## Components

Implementasi komponen kanonis tersimpan sebagai file HTML sticker sheet di folder
`components/` (masing-masing dengan penanda komentar `<!-- COMPONENT: name -->`),
dengan konfigurasi token Tailwind di `tailwind.config.js`.

- **Badge** → `components/badge.html` — `badge-status`, `badge-success`, `badge-warning`, `badge-error`, `badge-numeric`, `badge-dot`
- **Button** → `components/button.html` — `button-primary`, `button-secondary`, `button-tertiary`, `button-primary-disabled`, `button-icon`, `button-with-icon`
- **Card** → `components/card.html` — `card-elevated`, `card-action`, `card-interactive`
- **Input Field** → `components/input-field.html` — `input-field-text`, `input-field-password`, `input-field-icon`
- **Table** → `components/table.html` — `table-standard`, `table-interactive`

## Halaman & Tangkapan Layar

Seluruh 8 halaman dari proyek Stitch **Web Portal Poliban Mitra Industri dan lowongan magang** (`12473434627433114120`) disimpan di folder `design/` pada lebar desktop `1280px`:

| Halaman | HTML | Tangkapan Layar | Ukuran Kanvas |
| --- | --- | --- | --- |
| Beranda — Portal Poliban | `Beranda.html` | `Beranda.webp` | 1280×4189 px |
| Profil — Poliban | `Profil.html` | `Profil.webp` | 1280×2278 px |
| Daftar Berita | `DaftarBerita.html` | `DaftarBerita.webp` | 1280×1645 px |
| Detail Berita | `DetailBerita.html` | `DetailBerita.webp` | 1280×1742 px |
| Mitra Industri & Lowongan Magang | `MitraDanLowonganMagang.html` | `MitraDanLowonganMagang.webp` | 1280×1377 px |
| Login Admin | `LoginAdmin.html` | `LoginAdmin.webp` | 1280×1024 px |
| Dashboard Admin | `DashboardAdmin.html` | `DashboardAdmin.webp` | 1280×1024 px |
| Kelola Berita, Mitra & Magang | `KelolaBeritaMitraMagang.html` | `KelolaBeritaMitraMagang.webp` | 1280×1024 px |

Aset gambar lokal yang direferensikan oleh halaman HTML tersimpan di `design/images/` (`hero_kampus_poliban.jpg`, `hero_magang_industri.jpg`, `direktur_poliban.jpg`, `berita_kemitraan.jpg`, `berita_lab_vokasi.jpg`, `fasilitas_bengkel.jpg`).
