<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::where('role', User::ROLE_ADMIN)->value('id')
            ?? User::query()->value('id')
            ?? User::factory()->admin()->create()->id;

        $posts = [
            [
                'title' => 'Poliban Teken MoU Magang Bersertifikat dengan 14 Perusahaan Energi & Pertambangan',
                'slug' => 'poliban-teken-mou-magang-bersertifikat-14-perusahaan-energi',
                'type' => 'berita',
                'category' => 'Kemitraan Industri',
                'excerpt' => 'Kolaborasi mencakup penempatan 120 mahasiswa dan penyelarasan kurikulum bengkel alat berat.',
                'body' => "<strong>Banjarmasin</strong> — Politeknik Negeri Banjarmasin (Poliban) resmi memperluas jejaring kemitraan industri melalui penandatanganan nota kesepahaman (MoU) bersama 14 perusahaan sektor energi, pertambangan, dan infrastruktur di Kalimantan Selatan.\n\nKerja sama ini membuka kuota penempatan magang bersertifikat bagi 120 mahasiswa semester akhir untuk periode Semester Genap 2027.\n\n## Penyelarasan Kurikulum dan Konversi SKS\n\nSelain penempatan magang selama enam bulan, mitra industri turut terlibat dalam peninjauan kurikulum praktik bengkel serta penyediaan instruktur tamu.",
                'image' => '/images/berita_kemitraan.jpg',
                'published_at' => '2026-12-24 09:00:00',
            ],
            [
                'title' => 'Tim Otomasi Poliban Raih Juara I Kontes Vokasi Nasional 2026',
                'slug' => 'tim-otomasi-poliban-juara-i-kontes-vokasi-nasional-2026',
                'type' => 'berita',
                'category' => 'Prestasi Vokasi',
                'excerpt' => 'Inovasi kendali PLC hemat energi karya mahasiswa Teknik Elektro unggul di tingkat nasional.',
                'body' => "<strong>Banjarbaru</strong> — Tim mahasiswa Jurusan Teknik Elektro Politeknik Negeri Banjarmasin meraih Juara I Kontes Vokasi Nasional 2026 melalui inovasi sistem kendali PLC hemat energi untuk lini produksi kecil.",
                'image' => '/images/berita_lab_vokasi.jpg',
                'published_at' => '2026-12-20 10:00:00',
            ],
            [
                'title' => 'Job Fair & Campus Hiring Poliban Hadirkan 28 Perusahaan Mitra',
                'slug' => 'job-fair-campus-hiring-poliban-28-perusahaan-mitra',
                'type' => 'berita',
                'category' => 'Magang & Karier',
                'excerpt' => 'Lebih dari 650 mahasiswa dan alumni mengikuti seleksi langsung posisi magang dan rekrutmen awal.',
                'body' => '<strong>Banjarmasin</strong> — Sebanyak 28 perusahaan mitra mengikuti Job Fair & Campus Hiring Poliban 2026 yang digelar di Gedung Serbaguna Kampus Utama.',
                'image' => '/images/hero_magang_industri.jpg',
                'published_at' => '2026-12-16 08:30:00',
            ],
            [
                'title' => 'Peresmian Laboratorium Uji Material Konstruksi Lahan Basah',
                'slug' => 'peresmian-laboratorium-uji-material-konstruksi-lahan-basah',
                'type' => 'berita',
                'category' => 'Akademik',
                'excerpt' => 'Fasilitas baru Jurusan Teknik Sipil ini siap melayani praktikum mahasiswa sekaligus pengujian proyek daerah.',
                'body' => '<strong>Banjarmasin</strong> — Politeknik Negeri Banjarmasin meresmikan Laboratorium Uji Material Konstruksi Lahan Basah yang dilengkapi peralatan uji beton, aspal, dan geoteknik.',
                'image' => '/images/fasilitas_bengkel.jpg',
                'published_at' => '2026-12-11 13:00:00',
            ],
            [
                'title' => 'Jadwal Pembekalan Magang Gelombang I Tahun 2027',
                'slug' => 'pembekalan-magang-gelombang-i-2027',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'excerpt' => 'Wajib diikuti seluruh mahasiswa semester 6 di Gedung Serbaguna Poliban.',
                'body' => 'Seluruh mahasiswa semester 6 yang akan mengikuti magang Gelombang I Tahun 2027 wajib mengikuti pembekalan kesiapan kerja, keselamatan kerja (K3), dan etika profesional di Gedung Serbaguna Poliban.',
                'image' => '/images/hero_kampus_poliban.jpg',
                'published_at' => '2026-12-26 09:00:00',
            ],
            [
                'title' => 'Batas Akhir Unggah Logbook Magang Semester Ganjil',
                'slug' => 'batas-akhir-unggah-logbook-magang-semester-ganjil',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'excerpt' => 'Pengisian melalui sistem SIMAGANG ditutup pada 30 Des 2026 pukul 23.59 WITA.',
                'body' => 'Pengisian logbook magang Semester Ganjil melalui sistem SIMAGANG ditutup pada 30 Desember 2026 pukul 23.59 WITA.',
                'image' => null,
                'published_at' => '2026-12-21 09:00:00',
            ],
            [
                'title' => 'Pembukaan Beasiswa Ikatan Dinas Mitra Perbankan',
                'slug' => 'pembukaan-beasiswa-ikatan-dinas-mitra-perbankan',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'excerpt' => 'Khusus mahasiswa berprestasi Jurusan Akuntansi & Administrasi Bisnis.',
                'body' => 'Pembukaan pendaftaran beasiswa ikatan dinas bagi mahasiswa berprestasi Jurusan Akuntansi & Administrasi Bisnis yang berminat bergabung dengan mitra perbankan daerah.',
                'image' => null,
                'published_at' => '2026-12-15 09:00:00',
            ],
        ];

        foreach ($posts as $post) {
            Post::firstOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, ['author_id' => $authorId, 'is_published' => true]),
            );
        }
    }
}
