<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'eyebrow' => 'Fokus Kemitraan 2027',
                'title' => 'Jembatan Talenta Vokasi Menuju Industri Unggulan',
                'description' => 'Temukan ratusan lowongan magang bersertifikat dari 140+ mitra industri nasional dan multinasional yang terhubung langsung dengan program studi Politeknik Negeri Banjarmasin.',
                'image' => '/images/hero_magang_industri.jpg',
                'primary_cta_label' => 'Jelajahi Lowongan Magang',
                'primary_cta_url' => '/internships',
                'secondary_cta_label' => 'Lihat Daftar Mitra',
                'secondary_cta_url' => '/partners',
                'stats' => [
                    ['value' => '142', 'label' => 'Mitra Industri Aktif'],
                    ['value' => '68', 'label' => 'Lowongan Magang Buka'],
                    ['value' => '1.240', 'label' => 'Mahasiswa Terserap'],
                    ['value' => '94%', 'label' => 'Tingkat Penyerapan Kerja'],
                ],
                'sort_order' => 1,
            ],
            [
                'eyebrow' => 'Kampus Vokasi Unggul Kalimantan Selatan',
                'title' => 'Sinergi Pendidikan Vokasi & Kebutuhan Dunia Kerja',
                'description' => 'Didukung 5 jurusan unggulan, laboratorium berstandar industri, dan kurikulum berbasis proyek nyata bersama mitra strategis di sektor pertambangan, energi, dan teknologi informasi.',
                'image' => '/images/hero_kampus_poliban.jpg',
                'primary_cta_label' => 'Baca Berita Kampus',
                'primary_cta_url' => '/berita',
                'secondary_cta_label' => null,
                'secondary_cta_url' => null,
                'stats' => null,
                'sort_order' => 2,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::firstOrCreate(['title' => $slide['title']], $slide);
        }
    }
}
