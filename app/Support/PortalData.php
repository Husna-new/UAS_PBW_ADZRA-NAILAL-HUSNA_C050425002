<?php

namespace App\Support;

/**
 * Data contoh untuk tahap frontend publik.
 * Seluruh data diganti oleh Eloquent pada tahap backend (tanpa perubahan database di sini).
 */
class PortalData
{
    public static function announcement(): string
    {
        return 'Pendaftaran Magang Industri Semester Genap 2027 Dibuka hingga 20 Jan 2027';
    }

    public static function footerLinks(): array
    {
        return [
            'sistem_informasi' => [
                ['label' => 'SIAKAD Poliban', 'url' => '#sistem-informasi'],
                ['label' => 'SIMAGANG & Karier', 'url' => '/internships'],
                ['label' => 'E-Learning Vokasi', 'url' => '#sistem-informasi'],
                ['label' => 'Perpustakaan Digital', 'url' => '#sistem-informasi'],
            ],
            'kemitraan' => [
                ['label' => 'Direktori Mitra Industri', 'url' => '/partners'],
                ['label' => 'Lowongan Magang Aktif', 'url' => '/internships'],
                ['label' => 'Berita & Pengumuman', 'url' => '/berita'],
                ['label' => 'Login Admin Portal', 'url' => '#sistem-informasi'],
            ],
        ];
    }

    public static function heroSlides(): array
    {
        return [
            [
                'eyebrow' => 'Fokus Kemitraan 2027',
                'title' => 'Jembatan Talenta Vokasi Menuju Industri Unggulan',
                'description' => 'Temukan ratusan lowongan magang bersertifikat dari 140+ mitra industri nasional dan multinasional yang terhubung langsung dengan program studi Politeknik Negeri Banjarmasin.',
                'image' => '/images/hero_magang_industri.jpg',
                'primary_cta' => ['label' => 'Jelajahi Lowongan Magang', 'url' => '/internships'],
                'secondary_cta' => ['label' => 'Lihat Daftar Mitra', 'url' => '/partners'],
                'stats' => [
                    ['value' => '142', 'label' => 'Mitra Industri Aktif'],
                    ['value' => '68', 'label' => 'Lowongan Magang Buka'],
                    ['value' => '1.240', 'label' => 'Mahasiswa Terserap'],
                    ['value' => '94%', 'label' => 'Tingkat Penyerapan Kerja'],
                ],
            ],
            [
                'eyebrow' => 'Kampus Vokasi Unggul Kalimantan Selatan',
                'title' => 'Sinergi Pendidikan Vokasi & Kebutuhan Dunia Kerja',
                'description' => 'Didukung 5 jurusan unggulan, laboratorium berstandar industri, dan kurikulum berbasis proyek nyata bersama mitra strategis di sektor pertambangan, energi, dan teknologi informasi.',
                'image' => '/images/hero_kampus_poliban.jpg',
                'primary_cta' => ['label' => 'Baca Berita Kampus', 'url' => '/berita'],
                'secondary_cta' => null,
                'stats' => [],
            ],
        ];
    }

    public static function director(): array
    {
        return [
            'name' => 'Joni Riadi, S.S.T., M.T.',
            'title' => 'Direktur Politeknik Negeri Banjarmasin',
            'image' => '/images/direktur_poliban.jpg',
            'heading' => 'Memperkuat Link and Match Vokasi bersama Dunia Industri Kalimantan Selatan',
            'quote' => '“Politeknik Negeri Banjarmasin berkomitmen menghadirkan pendidikan vokasi yang adaptif terhadap transformasi industri. Melalui portal kemitraan dan magang ini, mahasiswa memperoleh akses langsung ke pengalaman kerja nyata, sementara mitra industri mendapatkan talenta terampil yang siap berkontribusi sejak hari pertama.”',
        ];
    }

    public static function profile(): array
    {
        return [
            'facts' => [
                ['label' => 'Berdiri Sejak', 'value' => '1987'],
                ['label' => 'Jurusan Vokasi', 'value' => '5 Jurusan'],
                ['label' => 'Mitra Industri', 'value' => '85+ Mitra'],
            ],
            'vision' => '“Menjadi Perguruan Tinggi Vokasi yang Unggul, Inovatif, dan Berdaya Saing di Tingkat Nasional serta Berwawasan Global pada Tahun 2030.”',
            'missions' => [
                [
                    'title' => 'Pendidikan Vokasi Berbasis Industri',
                    'description' => 'Menyelenggarakan pendidikan tinggi vokasi yang berkualitas, adaptif, dan relevan dengan perkembangan ilmu pengetahuan, teknologi terapan, serta kebutuhan dunia industri.',
                ],
                [
                    'title' => 'Penelitian Terapan & Inovasi',
                    'description' => 'Melaksanakan penelitian terapan yang menghasilkan inovasi teknologi tepat guna dan solusi nyata bagi peningkatan produktivitas sektor industri dan UMKM.',
                ],
                [
                    'title' => 'Pengabdian kepada Masyarakat',
                    'description' => 'Menyebarluaskan hasil pendidikan dan penelitian terapan melalui program pengabdian masyarakat yang berkelanjutan untuk mendorong kemandirian daerah.',
                ],
                [
                    'title' => 'Tata Kelola & Kemitraan Strategis',
                    'description' => 'Mengembangkan tata kelola institusi yang akuntabel serta memperluas jejaring kemitraan nasional dan internasional untuk program magang, sertifikasi, dan penyerapan lulusan.',
                ],
            ],
        ];
    }

    public static function studyPrograms(): array
    {
        return [
            [
                'code' => 'JURUSAN TEKNIK SIPIL & KEBUMIAN',
                'title' => 'Teknik Sipil, Konstruksi Jalan & Teknik Pertambangan',
                'description' => 'Jenjang D3 & D4 dengan fokus infrastruktur lahan basah dan geoteknik tambang.',
                'degrees' => 'D3 & D4',
                'focus' => ['Konstruksi Jalan', 'Teknik Pertambangan', 'Uji Material'],
            ],
            [
                'code' => 'JURUSAN TEKNIK MESIN',
                'title' => 'Teknik Mesin & Teknologi Rekayasa Otomasi',
                'description' => 'Konsentrasi alat berat, manufaktur presisi, dan perawatan mesin industri.',
                'degrees' => 'D3 & D4',
                'focus' => ['Alat Berat', 'Manufaktur Presisi', 'Otomasi Industri'],
            ],
            [
                'code' => 'JURUSAN TEKNIK ELEKTRO',
                'title' => 'Teknik Informatika, Teknik Listrik & Elektronika',
                'description' => 'Pengembangan perangkat lunak, sistem tenaga listrik, dan jaringan telekomunikasi.',
                'degrees' => 'D3 & D4',
                'focus' => ['Teknik Informatika', 'Teknik Listrik', 'Jaringan Telekomunikasi'],
            ],
            [
                'code' => 'JURUSAN AKUNTANSI & ADMINISTRASI BISNIS',
                'title' => 'Akuntansi, Keuangan Perbankan & Administrasi Bisnis',
                'description' => 'Pendidikan terapan pada akuntansi digital, layanan perbankan, dan logistik bisnis.',
                'degrees' => 'D3 & D4',
                'focus' => ['Akuntansi Digital', 'Perbankan', 'Logistik & Administrasi'],
            ],
        ];
    }

    public static function facilities(): array
    {
        return [
            [
                'name' => 'Bengkel & Laboratorium Terpadu',
                'category' => 'Laboratorium Vokasi',
                'description' => '38 laboratorium dan bengkel praktik terpadu dengan simulator alat berat, peralatan manufaktur presisi, dan sistem kendali industri.',
                'image' => '/images/fasilitas_bengkel.jpg',
                'highlights' => ['Lab Komputer & Jaringan', 'Bengkel Alat Berat', 'Uji Material Sipil'],
            ],
            [
                'name' => 'Laboratorium Uji Material Konstruksi',
                'category' => 'Fasilitas Uji Terakreditasi',
                'description' => 'Pusat uji material konstruksi lahan basah bersertifikat KAN yang melayani praktikum mahasiswa sekaligus pengujian proyek daerah.',
                'image' => '/images/berita_lab_vokasi.jpg',
                'highlights' => ['Uji Beton & Aspal', 'Geoteknik', 'Sertifikasi KAN'],
            ],
            [
                'name' => 'Perpustakaan & Pusat Sumber Belajar',
                'category' => 'Sumber Akademik',
                'description' => 'Koleksi buku teknis, jurnal ilmiah, dan akses perpustakaan digital untuk mendukung pembelajaran berbasis proyek.',
                'image' => '/images/hero_kampus_poliban.jpg',
                'highlights' => ['Perpustakaan Digital', 'Ruang Diskusi', 'Jurnal Terapan'],
            ],
        ];
    }

    public static function testimonials(): array
    {
        return [
            [
                'quote' => '“Mahasiswa magang dari Poliban memiliki kesiapan teknis yang sangat baik. Dalam dua minggu pertama, mereka sudah mampu membaca diagram kelistrikan dan mengikuti prosedur K3 tambang secara disiplin.”',
                'name' => 'Ir. Budi Santoso',
                'role' => 'Human Capital Manager • PT Adaro Indonesia Tbk',
                'badge' => 'Mitra Industri',
                'badge_class' => 'bg-accent text-on-accent',
            ],
            [
                'quote' => '“Melalui portal magang Poliban, saya diterima magang sebagai Network Engineer di Telkom Witel Kalsel pada semester 6 dan langsung direkrut menjadi staf tetap setelah wisuda.”',
                'name' => 'Nadia Rahmawati, A.Md.Kom.',
                'role' => 'Alumni D3 Teknik Informatika 2025',
                'badge' => 'Alumni',
                'badge_class' => 'bg-light-primary-container text-light-on-primary-container',
            ],
        ];
    }

    public static function partners(): array
    {
        return [
            [
                'slug' => 'adaro-indonesia',
                'name' => 'PT Adaro Indonesia Tbk',
                'field' => 'Pertambangan & Energi',
                'description' => 'Mitra strategis sejak 2018 untuk penempatan magang teknik alat berat, kelistrikan tambang, dan program sertifikasi K3.',
                'location' => 'Tanjung, Tabalong',
                'since' => '2018',
                'website' => 'https://www.adaro.com',
                'initials' => 'AI',
                'active_mou' => true,
                'next_period' => null,
            ],
            [
                'slug' => 'telkom-indonesia',
                'name' => 'PT Telkom Indonesia (Persero) Tbk',
                'field' => 'Telekomunikasi & TI',
                'description' => 'Kolaborasi penyelarasan kurikulum teknik informatika, jaringan, dan komputasi awan untuk Witel Kalimantan Selatan.',
                'location' => 'Banjarmasin',
                'since' => '2019',
                'website' => 'https://www.telkom.co.id',
                'initials' => 'TI',
                'active_mou' => true,
                'next_period' => null,
            ],
            [
                'slug' => 'wijaya-karya',
                'name' => 'PT Wijaya Karya (Persero) Tbk',
                'field' => 'Konstruksi & Infrastruktur',
                'description' => 'Penempatan mahasiswa pada proyek strategis nasional di Kalimantan Selatan dengan pendampingan pengawasan lapangan.',
                'location' => 'Banjarbaru',
                'since' => '2020',
                'website' => 'https://www.wika.co.id',
                'initials' => 'WK',
                'active_mou' => true,
                'next_period' => null,
            ],
            [
                'slug' => 'bank-kalsel',
                'name' => 'PT Bank Pembangunan Daerah Kalsel',
                'field' => 'Perbankan Daerah',
                'description' => 'Program magang akuntansi, keuangan perbankan, dan layanan digital dengan peluang ikatan dinas bagi lulusan berprestasi.',
                'location' => 'Banjarmasin',
                'since' => '2019',
                'website' => 'https://www.bankkalsel.co.id',
                'initials' => 'BK',
                'active_mou' => true,
                'next_period' => null,
            ],
            [
                'slug' => 'pln-kalselteng',
                'name' => 'PT PLN (Persero) UIW Kalselteng',
                'field' => 'Ketenagalistrikan',
                'description' => 'Penempatan teknik listrik dan sistem kendali dengan pendampingan langsung oleh mentor lapangan PLN.',
                'location' => 'Banjarbaru',
                'since' => '2017',
                'website' => 'https://web.pln.co.id',
                'initials' => 'PL',
                'active_mou' => true,
                'next_period' => null,
            ],
            [
                'slug' => 'pelindo-regional-3',
                'name' => 'PT Pelabuhan Indonesia (Persero)',
                'field' => 'Logistik & Kepelabuhanan',
                'description' => 'Kemitraan program magang administrasi bisnis dan logistik maritim di Pelabuhan Trisakti Banjarmasin.',
                'location' => 'Trisakti, Banjarmasin',
                'since' => '2021',
                'website' => 'https://www.pelindo.co.id',
                'initials' => 'PI',
                'active_mou' => true,
                'next_period' => 'Mar 2027',
            ],
        ];
    }

    public static function internships(): array
    {
        return [
            [
                'slug' => 'teknisi-pemeliharaan-alat-berat',
                'title' => 'Teknisi Pemeliharaan Alat Berat',
                'partner_slug' => 'adaro-indonesia',
                'location' => 'Tabalong',
                'study_program' => 'Teknik Mesin & Alat Berat',
                'duration' => '6 bulan',
                'quota' => 12,
                'deadline' => '2027-01-18',
                'status' => 'Dibuka',
                'summary' => 'Durasi 6 bulan • D3 Teknik Mesin & Alat Berat • Uang saku & asrama disediakan.',
                'description' => 'Magang pada unit pemeliharaan armada alat berat tambang, meliputi inspeksi rutin, diagnostik mesin diesel, dan penerapan prosedur keselamatan kerja (K3) tambang bersama mentor lapangan.',
                'requirements' => [
                    'Mahasiswa aktif semester 5–8 D3/D4 Teknik Mesin atau Teknik Alat Berat',
                    'Memiliki sertifikat pelatihan K3 dasar atau bersedia mengikuti pembekalan',
                    'Mampu membaca manual teknis dan diagram hidrolika dasar',
                    'Bersedia penempatan di lokasi tambang Tanjung, Tabalong',
                ],
                'benefits' => ['Uang saku bulanan', 'Asrama & transportasi lapangan', 'Sertifikat kompetensi K3'],
                'contact_email' => 'magang@poliban.ac.id',
                'apply_url' => 'mailto:magang@poliban.ac.id?subject=Magang%20Teknisi%20Pemeliharaan%20Alat%20Berat',
            ],
            [
                'slug' => 'junior-network-cloud-engineer',
                'title' => 'Junior Network & Cloud Engineer',
                'partner_slug' => 'telkom-indonesia',
                'location' => 'Banjarmasin',
                'study_program' => 'Teknik Informatika & Elektronika',
                'duration' => '6 bulan',
                'quota' => 8,
                'deadline' => '2027-01-15',
                'status' => 'Prioritas Mitra',
                'summary' => 'Durasi 6 bulan • D3/D4 Teknik Informatika & Elektronika • Konversi 20 SKS MBKM.',
                'description' => 'Terlibat dalam operasi jaringan telekomunikasi, pemantauan layanan awan, dan proyek integrasi sistem bersama tim engineering Telkom Witel Kalimantan Selatan.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Teknik Informatika, Teknik Listrik, atau Elektronika',
                    'Pemahaman dasar jaringan TCP/IP, routing, dan sistem operasi Linux',
                    'Mampu bekerja dalam tim dan mengikuti prosedur operasional layanan',
                    'Nilai mata kuliah praktikum minimum B',
                ],
                'benefits' => ['Konversi hingga 20 SKS MBKM', 'Mentoring engineer bersertifikat', 'Uang saku bulanan'],
                'contact_email' => 'magang@poliban.ac.id',
                'apply_url' => 'mailto:magang@poliban.ac.id?subject=Magang%20Junior%20Network%20%26%20Cloud%20Engineer',
            ],
            [
                'slug' => 'asisten-pengawasan-proyek-sipil',
                'title' => 'Asisten Pengawasan Proyek Sipil',
                'partner_slug' => 'wijaya-karya',
                'location' => 'Banjarbaru',
                'study_program' => 'Teknik Sipil & Bangunan Gedung',
                'duration' => '5 bulan',
                'quota' => 5,
                'deadline' => '2027-01-05',
                'status' => 'Segera Ditutup',
                'summary' => 'Durasi 5 bulan • D3/D4 Teknik Sipil & Bangunan Gedung • Sertifikat kompetensi K3.',
                'description' => 'Mendampingi tim quality control dan pengawasan lapangan pada proyek infrastruktur strategis, termasuk pemeriksaan mutu material, dokumentasi harian, dan keselamatan konstruksi.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Teknik Sipil atau Konstruksi Jalan',
                    'Pemahaman dasar gambar kerja dan uji mutu material',
                    'Disiplin, teliti, dan bersedia bekerja di lapangan',
                    'Memiliki alat pelindung diri (APD) pribadi',
                ],
                'benefits' => ['Pelatihan sertifikasi K3', 'Uang saku bulanan', 'Sertifikat magang'],
                'contact_email' => 'magang@poliban.ac.id',
                'apply_url' => 'mailto:magang@poliban.ac.id?subject=Magang%20Asisten%20Pengawasan%20Proyek%20Sipil',
            ],
            [
                'slug' => 'analis-operasional-perbankan',
                'title' => 'Analis Operasional & Perbankan',
                'partner_slug' => 'bank-kalsel',
                'location' => 'Banjarmasin',
                'study_program' => 'Akuntansi & Keuangan Perbankan',
                'duration' => '6 bulan',
                'quota' => 6,
                'deadline' => '2027-01-22',
                'status' => 'Dibuka',
                'summary' => 'Durasi 6 bulan • D3/D4 Akuntansi & Keuangan Perbankan • Peluang ikatan dinas.',
                'description' => 'Penempatan pada unit layanan nasabah, operasional cabang, dan analisis data transaksi dengan pendampingan staf perbankan daerah.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Akuntansi, Keuangan Perbankan, atau Administrasi Bisnis',
                    'Pemahaman dasar akuntansi dan layanan perbankan',
                    'Komunikasi baik, rapi, dan berorientasi pada layanan nasabah',
                    'Mampu mengoperasikan aplikasi spreadsheet',
                ],
                'benefits' => ['Uang saku bulanan', 'Pelatihan layanan perbankan', 'Peluang ikatan dinas'],
                'contact_email' => 'magang@poliban.ac.id',
                'apply_url' => 'mailto:magang@poliban.ac.id?subject=Magang%20Analis%20Operasional%20%26%20Perbankan',
            ],
            [
                'slug' => 'teknisi-distribusi-tenaga-listrik',
                'title' => 'Teknisi Distribusi Tenaga Listrik',
                'partner_slug' => 'pln-kalselteng',
                'location' => 'Banjarbaru',
                'study_program' => 'Teknik Listrik',
                'duration' => '6 bulan',
                'quota' => 10,
                'deadline' => '2027-01-25',
                'status' => 'Dibuka',
                'summary' => 'Durasi 6 bulan • D3 Teknik Listrik • Pendampingan langsung oleh mentor lapangan PLN.',
                'description' => 'Praktik lapangan pada operasi dan pemeliharaan jaringan distribusi tenaga listrik, pengukuran parameter listrik, serta penerapan standar keselamatan ketenagalistrikan.',
                'requirements' => [
                    'Mahasiswa aktif D3 Teknik Listrik atau Teknik Elektro',
                    'Pemahaman dasar rangkaian listrik dan sistem distribusi',
                    'Sehat jasmani dan bersedia bekerja di lapangan',
                    'Mematuhi standar K3 dan prosedur keselamatan listrik',
                ],
                'benefits' => ['Pendampingan mentor PLN', 'Uang saku & APD', 'Sertifikat kompetensi'],
                'contact_email' => 'magang@poliban.ac.id',
                'apply_url' => 'mailto:magang@poliban.ac.id?subject=Magang%20Teknisi%20Distribusi%20Tenaga%20Listrik',
            ],
            [
                'slug' => 'staf-pengendalian-mutu-pelabuhan',
                'title' => 'Staf Pengendalian Mutu Pelabuhan',
                'partner_slug' => 'pelindo-regional-3',
                'location' => 'Banjarmasin',
                'study_program' => 'Administrasi Bisnis & Logistik',
                'duration' => '6 bulan',
                'quota' => 4,
                'deadline' => '2026-12-20',
                'status' => 'Ditutup',
                'summary' => 'Durasi 6 bulan • D3 Administrasi Bisnis & Logistik • Seleksi tahap wawancara selesai.',
                'description' => 'Pendampingan administrasi pengendalian mutu layanan kepelabuhanan dan dokumentasi arus logistik di Pelabuhan Trisakti Banjarmasin.',
                'requirements' => [
                    'Mahasiswa aktif D3 Administrasi Bisnis atau Logistik',
                    'Teliti dalam pencatatan dan dokumentasi',
                    'Mampu berkomunikasi dengan pihak eksternal',
                ],
                'benefits' => ['Uang saku bulanan', 'Sertifikat magang'],
                'contact_email' => 'magang@poliban.ac.id',
                'apply_url' => 'mailto:magang@poliban.ac.id?subject=Magang%20Staf%20Pengendalian%20Mutu%20Pelabuhan',
            ],
        ];
    }

    public static function posts(): array
    {
        return [
            [
                'slug' => 'poliban-teken-mou-magang-bersertifikat-14-perusahaan-energi',
                'title' => 'Poliban Teken MoU Magang Bersertifikat dengan 14 Perusahaan Energi & Pertambangan',
                'category' => 'Kemitraan Industri',
                'date' => '2026-12-24',
                'excerpt' => 'Kolaborasi mencakup penempatan 120 mahasiswa dan penyelarasan kurikulum bengkel alat berat.',
                'image' => '/images/berita_kemitraan.jpg',
                'image_caption' => 'Direktur Poliban bersama perwakilan pimpinan perusahaan mitra usai penandatanganan nota kesepahaman di Aula Kampus Utama, Banjarmasin.',
                'author' => 'Tim Humas & Kerja Sama Poliban',
                'reading_time' => '4 menit',
                'featured' => true,
                'body' => [
                    ['type' => 'paragraph', 'text' => '<strong>Banjarmasin</strong> — Politeknik Negeri Banjarmasin (Poliban) resmi memperluas jejaring kemitraan industri melalui penandatanganan nota kesepahaman (MoU) bersama 14 perusahaan sektor energi, pertambangan, dan infrastruktur di Kalimantan Selatan.'],
                    ['type' => 'paragraph', 'text' => 'Kerja sama ini membuka kuota penempatan magang bersertifikat bagi 120 mahasiswa semester akhir dari Jurusan Teknik Mesin, Teknik Sipil, Teknik Elektro, dan Akuntansi untuk periode Semester Genap 2027.'],
                    ['type' => 'heading', 'text' => 'Penyelarasan Kurikulum dan Konversi SKS'],
                    ['type' => 'paragraph', 'text' => 'Selain penempatan magang selama enam bulan, mitra industri turut terlibat dalam peninjauan kurikulum praktik bengkel serta penyediaan instruktur tamu. Mahasiswa yang lolos seleksi akan memperoleh pengakuan konversi hingga 20 SKS serta sertifikat kompetensi resmi.'],
                    ['type' => 'paragraph', 'text' => 'Pendaftaran seleksi tahap pertama telah dibuka melalui menu Mitra & Lowongan Magang pada portal ini hingga 18 Januari 2027.'],
                ],
            ],
            [
                'slug' => 'tim-otomasi-poliban-juara-i-kontes-vokasi-nasional-2026',
                'title' => 'Tim Otomasi Poliban Raih Juara I Kontes Vokasi Nasional 2026',
                'category' => 'Prestasi Vokasi',
                'date' => '2026-12-20',
                'excerpt' => 'Inovasi kendali PLC hemat energi karya mahasiswa Teknik Elektro unggul di tingkat nasional.',
                'image' => '/images/berita_lab_vokasi.jpg',
                'image_caption' => 'Tim mahasiswa Teknik Elektro saat menguji prototipe kendali PLC di Laboratorium Otomasi Poliban.',
                'author' => 'Tim Humas Poliban',
                'reading_time' => '3 menit',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => '<strong>Banjarbaru</strong> — Tim mahasiswa Jurusan Teknik Elektro Politeknik Negeri Banjarmasin meraih Juara I Kontes Vokasi Nasional 2026 melalui inovasi sistem kendali PLC hemat energi untuk lini produksi kecil.'],
                    ['type' => 'paragraph', 'text' => 'Prototipe yang dikembangkan berhasil menurunkan konsumsi daya hingga 18 persen dibandingkan konfigurasi konvensional dan mendapat apresiasi dari dewan juri atas penerapan standar keselamatan industri.'],
                    ['type' => 'heading', 'text' => 'Kolaborasi dengan Mitra Industri'],
                    ['type' => 'paragraph', 'text' => 'Penelitian ini didukung fasilitas laboratorium otomasi serta masukan teknis dari mitra industri yang terlibat dalam penyelarasan kurikulum teknik kendali.'],
                ],
            ],
            [
                'slug' => 'job-fair-campus-hiring-poliban-28-perusahaan-mitra',
                'title' => 'Job Fair & Campus Hiring Poliban Hadirkan 28 Perusahaan Mitra',
                'category' => 'Magang & Karier',
                'date' => '2026-12-16',
                'excerpt' => 'Lebih dari 650 mahasiswa dan alumni mengikuti seleksi langsung posisi magang dan rekrutmen awal.',
                'image' => '/images/hero_magang_industri.jpg',
                'image_caption' => 'Mahasiswa berkonsultasi dengan perwakilan perusahaan mitra pada kegiatan Job Fair Poliban.',
                'author' => 'Unit Kerja Sama & Hubungan Industri',
                'reading_time' => '3 menit',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => '<strong>Banjarmasin</strong> — Sebanyak 28 perusahaan mitra mengikuti Job Fair & Campus Hiring Poliban 2026 yang digelar di Gedung Serbaguna Kampus Utama.'],
                    ['type' => 'paragraph', 'text' => 'Kegiatan ini mempertemukan lebih dari 650 mahasiswa tingkat akhir dan alumni dengan perekrut untuk posisi magang bersertifikat maupun rekrutmen awal di sektor energi, telekomunikasi, konstruksi, dan perbankan.'],
                    ['type' => 'paragraph', 'text' => 'Informasi lowongan lanjutan dapat diakses melalui halaman Lowongan Magang pada portal ini.'],
                ],
            ],
            [
                'slug' => 'peresmian-laboratorium-uji-material-konstruksi-lahan-basah',
                'title' => 'Peresmian Laboratorium Uji Material Konstruksi Lahan Basah',
                'category' => 'Akademik',
                'date' => '2026-12-11',
                'excerpt' => 'Fasilitas baru Jurusan Teknik Sipil ini siap melayani praktikum mahasiswa sekaligus pengujian proyek daerah.',
                'image' => '/images/fasilitas_bengkel.jpg',
                'image_caption' => 'Fasilitas laboratorium dan bengkel praktik terpadu Jurusan Teknik Sipil Poliban.',
                'author' => 'Tim Humas Poliban',
                'reading_time' => '3 menit',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => '<strong>Banjarmasin</strong> — Politeknik Negeri Banjarmasin meresmikan Laboratorium Uji Material Konstruksi Lahan Basah yang dilengkapi peralatan uji beton, aspal, dan geoteknik.'],
                    ['type' => 'paragraph', 'text' => 'Fasilitas ini melayani praktikum mahasiswa Teknik Sipil sekaligus membuka layanan pengujian material bagi proyek infrastruktur daerah melalui skema kemitraan.'],
                ],
            ],
            [
                'slug' => 'pembekalan-magang-gelombang-i-2027',
                'title' => 'Jadwal Pembekalan Magang Gelombang I Tahun 2027',
                'category' => 'Pengumuman',
                'date' => '2026-12-26',
                'excerpt' => 'Wajib diikuti seluruh mahasiswa semester 6 di Gedung Serbaguna Poliban.',
                'image' => '/images/hero_kampus_poliban.jpg',
                'image_caption' => 'Kampus Utama Politeknik Negeri Banjarmasin.',
                'author' => 'Unit Kerja Sama & Hubungan Industri',
                'reading_time' => '2 menit',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Seluruh mahasiswa semester 6 yang akan mengikuti magang Gelombang I Tahun 2027 wajib mengikuti pembekalan kesiapan kerja, keselamatan kerja (K3), dan etika profesional di Gedung Serbaguna Poliban.'],
                    ['type' => 'paragraph', 'text' => 'Peserta diminta membawa kartu mahasiswa dan melengkapi berkas administrasi melalui Unit Kerja Sama & Hubungan Industri paling lambat sebelum pelaksanaan.'],
                ],
            ],
        ];
    }

    public static function announcements(): array
    {
        return [
            [
                'date' => '2026-12-26',
                'title' => 'Jadwal Pembekalan Magang Gelombang I Tahun 2027',
                'description' => 'Wajib diikuti seluruh mahasiswa semester 6 di Gedung Serbaguna Poliban.',
                'is_new' => true,
            ],
            [
                'date' => '2026-12-21',
                'title' => 'Batas Akhir Unggah Logbook Magang Semester Ganjil',
                'description' => 'Pengisian melalui sistem SIMAGANG ditutup pada 30 Des 2026 pukul 23.59 WITA.',
                'is_new' => false,
            ],
            [
                'date' => '2026-12-15',
                'title' => 'Pembukaan Beasiswa Ikatan Dinas Mitra Perbankan',
                'description' => 'Khusus mahasiswa berprestasi Jurusan Akuntansi & Administrasi Bisnis.',
                'is_new' => false,
            ],
        ];
    }

    public static function partnerBySlug(string $slug): ?array
    {
        foreach (self::partners() as $partner) {
            if ($partner['slug'] === $slug) {
                return $partner;
            }
        }

        return null;
    }

    public static function internshipBySlug(string $slug): ?array
    {
        foreach (self::internships() as $internship) {
            if ($internship['slug'] === $slug) {
                return $internship;
            }
        }

        return null;
    }

    public static function postBySlug(string $slug): ?array
    {
        foreach (self::posts() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    public static function openQuotaForPartner(string $slug): int
    {
        $total = 0;
        foreach (self::internships() as $internship) {
            if ($internship['partner_slug'] === $slug && $internship['status'] !== 'Ditutup') {
                $total += $internship['quota'];
            }
        }

        return $total;
    }

    public static function badgeClass(string $status): string
    {
        return match ($status) {
            'Dibuka' => 'bg-success-container text-on-success-container',
            'Prioritas Mitra' => 'bg-accent text-on-accent',
            'Segera Ditutup' => 'bg-warning-container text-on-warning-container',
            'Ditutup' => 'bg-light-error-container text-light-on-error-container',
            default => 'bg-light-surface-container text-light-on-surface',
        };
    }

    public static function formatDate(string $date): string
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $parts = explode('-', $date);

        return sprintf('%d %s %d', (int) $parts[2], $months[(int) $parts[1] - 1], (int) $parts[0]);
    }
}
