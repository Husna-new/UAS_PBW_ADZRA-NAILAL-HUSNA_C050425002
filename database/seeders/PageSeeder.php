<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'profil-institusi',
                'title' => 'Profil Politeknik Negeri Banjarmasin',
                'body' => 'Perguruan tinggi vokasi negeri di Kalimantan Selatan yang menyelenggarakan pendidikan terapan, penelitian inovatif, dan kemitraan strategis bersama dunia usaha dan dunia industri.',
                'image' => '/images/hero_kampus_poliban.jpg',
                'meta' => [
                    'facts' => [
                        ['label' => 'Berdiri Sejak', 'value' => '1987'],
                        ['label' => 'Jurusan Vokasi', 'value' => '5 Jurusan'],
                        ['label' => 'Mitra Industri', 'value' => '85+ Mitra'],
                    ],
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'visi-institusi',
                'title' => 'Visi Institusi',
                'body' => '“Menjadi Perguruan Tinggi Vokasi yang Unggul, Inovatif, dan Berdaya Saing di Tingkat Nasional serta Berwawasan Global pada Tahun 2030.”',
                'image' => null,
                'meta' => null,
                'sort_order' => 2,
            ],
            [
                'slug' => 'misi-institusi',
                'title' => 'Misi Institusi',
                'body' => 'Menyelenggarakan pendidikan tinggi vokasi yang adaptif, melaksanakan penelitian terapan, mengabdikan hasil pendidikan kepada masyarakat, serta memperluas kemitraan strategis.',
                'image' => null,
                'meta' => [
                    'missions' => [
                        ['title' => 'Pendidikan Vokasi Berbasis Industri', 'description' => 'Menyelenggarakan pendidikan tinggi vokasi yang berkualitas, adaptif, dan relevan dengan perkembangan ilmu pengetahuan, teknologi terapan, serta kebutuhan dunia industri.'],
                        ['title' => 'Penelitian Terapan & Inovasi', 'description' => 'Melaksanakan penelitian terapan yang menghasilkan inovasi teknologi tepat guna dan solusi nyata bagi peningkatan produktivitas sektor industri dan UMKM.'],
                        ['title' => 'Pengabdian kepada Masyarakat', 'description' => 'Menyebarluaskan hasil pendidikan dan penelitian terapan melalui program pengabdian masyarakat yang berkelanjutan untuk mendorong kemandirian daerah.'],
                        ['title' => 'Tata Kelola & Kemitraan Strategis', 'description' => 'Mengembangkan tata kelola institusi yang akuntabel serta memperluas jejaring kemitraan nasional dan internasional untuk program magang, sertifikasi, dan penyerapan lulusan.'],
                    ],
                ],
                'sort_order' => 3,
            ],
            [
                'slug' => 'sambutan-pimpinan',
                'title' => 'Memperkuat Link and Match Vokasi bersama Dunia Industri Kalimantan Selatan',
                'body' => '“Politeknik Negeri Banjarmasin berkomitmen menghadirkan pendidikan vokasi yang adaptif terhadap transformasi industri. Melalui portal kemitraan dan magang ini, mahasiswa memperoleh akses langsung ke pengalaman kerja nyata, sementara mitra industri mendapatkan talenta terampil yang siap berkontribusi sejak hari pertama.”',
                'image' => '/images/direktur_poliban.jpg',
                'meta' => [
                    'name' => 'Joni Riadi, S.S.T., M.T.',
                    'title' => 'Direktur Politeknik Negeri Banjarmasin',
                ],
                'sort_order' => 4,
            ],
        ];

        foreach ($pages as $page) {
            Page::firstOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
