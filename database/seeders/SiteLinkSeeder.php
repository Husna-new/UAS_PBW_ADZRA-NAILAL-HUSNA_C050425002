<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['group' => 'sistem_informasi', 'label' => 'SIAKAD Poliban', 'url' => '#sistem-informasi', 'sort_order' => 1],
            ['group' => 'sistem_informasi', 'label' => 'SIMAGANG & Karier', 'url' => '/internships', 'sort_order' => 2],
            ['group' => 'sistem_informasi', 'label' => 'E-Learning Vokasi', 'url' => '#sistem-informasi', 'sort_order' => 3],
            ['group' => 'sistem_informasi', 'label' => 'Perpustakaan Digital', 'url' => '#sistem-informasi', 'sort_order' => 4],
            ['group' => 'kemitraan', 'label' => 'Direktori Mitra Industri', 'url' => '/partners', 'sort_order' => 1],
            ['group' => 'kemitraan', 'label' => 'Lowongan Magang Aktif', 'url' => '/internships', 'sort_order' => 2],
            ['group' => 'kemitraan', 'label' => 'Berita & Pengumuman', 'url' => '/berita', 'sort_order' => 3],
            ['group' => 'kemitraan', 'label' => 'Login Admin Portal', 'url' => '#sistem-informasi', 'sort_order' => 4],
        ];

        foreach ($links as $link) {
            SiteLink::firstOrCreate(
                ['group' => $link['group'], 'label' => $link['label']],
                $link,
            );
        }
    }
}
