<?php

namespace Database\Seeders;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Seeder;

class InternshipSeeder extends Seeder
{
    public function run(): void
    {
        $partnerIds = Partner::query()->pluck('id', 'slug');

        $internships = [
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

        foreach ($internships as $internship) {
            $slug = $internship['slug'];
            $partnerSlug = $internship['partner_slug'];
            unset($internship['partner_slug']);

            $internship['partner_id'] = $partnerIds[$partnerSlug]
                ?? Partner::where('slug', $partnerSlug)->firstOrFail()->id;

            Internship::firstOrCreate(['slug' => $slug], $internship);
        }
    }
}
