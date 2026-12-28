<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'slug' => 'bengkel-laboratorium-terpadu',
                'name' => 'Bengkel & Laboratorium Terpadu',
                'category' => 'Laboratorium Vokasi',
                'description' => '38 laboratorium dan bengkel praktik terpadu dengan simulator alat berat, peralatan manufaktur presisi, dan sistem kendali industri.',
                'image' => '/images/fasilitas_bengkel.jpg',
                'highlights' => ['Lab Komputer & Jaringan', 'Bengkel Alat Berat', 'Uji Material Sipil'],
                'sort_order' => 1,
            ],
            [
                'slug' => 'laboratorium-uji-material-konstruksi',
                'name' => 'Laboratorium Uji Material Konstruksi',
                'category' => 'Fasilitas Uji Terakreditasi',
                'description' => 'Pusat uji material konstruksi lahan basah bersertifikat KAN yang melayani praktikum mahasiswa sekaligus pengujian proyek daerah.',
                'image' => '/images/berita_lab_vokasi.jpg',
                'highlights' => ['Uji Beton & Aspal', 'Geoteknik', 'Sertifikasi KAN'],
                'sort_order' => 2,
            ],
            [
                'slug' => 'perpustakaan-pusat-sumber-belajar',
                'name' => 'Perpustakaan & Pusat Sumber Belajar',
                'category' => 'Sumber Akademik',
                'description' => 'Koleksi buku teknis, jurnal ilmiah, dan akses perpustakaan digital untuk mendukung pembelajaran berbasis proyek.',
                'image' => '/images/hero_kampus_poliban.jpg',
                'highlights' => ['Perpustakaan Digital', 'Ruang Diskusi', 'Jurnal Terapan'],
                'sort_order' => 3,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(['slug' => $facility['slug']], $facility);
        }
    }
}
