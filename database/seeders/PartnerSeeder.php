<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'slug' => 'adaro-indonesia',
                'name' => 'PT Adaro Indonesia Tbk',
                'field' => 'Pertambangan & Energi',
                'description' => 'Mitra strategis sejak 2018 untuk penempatan magang teknik alat berat, kelistrikan tambang, dan program sertifikasi K3.',
                'location' => 'Tanjung, Tabalong',
                'since_year' => 2018,
                'website' => 'https://www.adaro.com',
            ],
            [
                'slug' => 'telkom-indonesia',
                'name' => 'PT Telkom Indonesia (Persero) Tbk',
                'field' => 'Telekomunikasi & TI',
                'description' => 'Kolaborasi penyelarasan kurikulum teknik informatika, jaringan, dan komputasi awan untuk Witel Kalimantan Selatan.',
                'location' => 'Banjarmasin',
                'since_year' => 2019,
                'website' => 'https://www.telkom.co.id',
            ],
            [
                'slug' => 'wijaya-karya',
                'name' => 'PT Wijaya Karya (Persero) Tbk',
                'field' => 'Konstruksi & Infrastruktur',
                'description' => 'Penempatan mahasiswa pada proyek strategis nasional di Kalimantan Selatan dengan pendampingan pengawasan lapangan.',
                'location' => 'Banjarbaru',
                'since_year' => 2020,
                'website' => 'https://www.wika.co.id',
            ],
            [
                'slug' => 'bank-kalsel',
                'name' => 'PT Bank Pembangunan Daerah Kalsel',
                'field' => 'Perbankan Daerah',
                'description' => 'Program magang akuntansi, keuangan perbankan, dan layanan digital dengan peluang ikatan dinas bagi lulusan berprestasi.',
                'location' => 'Banjarmasin',
                'since_year' => 2019,
                'website' => 'https://www.bankkalsel.co.id',
            ],
            [
                'slug' => 'pln-kalselteng',
                'name' => 'PT PLN (Persero) UIW Kalselteng',
                'field' => 'Ketenagalistrikan',
                'description' => 'Penempatan teknik listrik dan sistem kendali dengan pendampingan langsung oleh mentor lapangan PLN.',
                'location' => 'Banjarbaru',
                'since_year' => 2017,
                'website' => 'https://web.pln.co.id',
            ],
            [
                'slug' => 'pelindo-regional-3',
                'name' => 'PT Pelabuhan Indonesia (Persero)',
                'field' => 'Logistik & Kepelabuhanan',
                'description' => 'Kemitraan program magang administrasi bisnis dan logistik maritim di Pelabuhan Trisakti Banjarmasin.',
                'location' => 'Trisakti, Banjarmasin',
                'since_year' => 2021,
                'website' => 'https://www.pelindo.co.id',
            ],
        ];

        foreach ($partners as $partner) {
            Partner::firstOrCreate(['slug' => $partner['slug']], $partner);
        }
    }
}
