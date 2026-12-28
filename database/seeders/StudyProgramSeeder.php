<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'slug' => 'teknik-sipil-konstruksi-jalan-pertambangan',
                'code' => 'JURUSAN TEKNIK SIPIL & KEBUMIAN',
                'name' => 'Teknik Sipil, Konstruksi Jalan & Teknik Pertambangan',
                'degree' => 'D3 & D4',
                'description' => 'Jenjang D3 & D4 dengan fokus infrastruktur lahan basah dan geoteknik tambang.',
                'focus' => ['Konstruksi Jalan', 'Teknik Pertambangan', 'Uji Material'],
                'sort_order' => 1,
            ],
            [
                'slug' => 'teknik-mesin-teknologi-rekayasa-otomasi',
                'code' => 'JURUSAN TEKNIK MESIN',
                'name' => 'Teknik Mesin & Teknologi Rekayasa Otomasi',
                'degree' => 'D3 & D4',
                'description' => 'Konsentrasi alat berat, manufaktur presisi, dan perawatan mesin industri.',
                'focus' => ['Alat Berat', 'Manufaktur Presisi', 'Otomasi Industri'],
                'sort_order' => 2,
            ],
            [
                'slug' => 'teknik-informatika-teknik-listrik-elektronika',
                'code' => 'JURUSAN TEKNIK ELEKTRO',
                'name' => 'Teknik Informatika, Teknik Listrik & Elektronika',
                'degree' => 'D3 & D4',
                'description' => 'Pengembangan perangkat lunak, sistem tenaga listrik, dan jaringan telekomunikasi.',
                'focus' => ['Teknik Informatika', 'Teknik Listrik', 'Jaringan Telekomunikasi'],
                'sort_order' => 3,
            ],
            [
                'slug' => 'akuntansi-keuangan-perbankan-administrasi-bisnis',
                'code' => 'JURUSAN AKUNTANSI & ADMINISTRASI BISNIS',
                'name' => 'Akuntansi, Keuangan Perbankan & Administrasi Bisnis',
                'degree' => 'D3 & D4',
                'description' => 'Pendidikan terapan pada akuntansi digital, layanan perbankan, dan logistik bisnis.',
                'focus' => ['Akuntansi Digital', 'Perbankan', 'Logistik & Administrasi'],
                'sort_order' => 4,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::firstOrCreate(['slug' => $program['slug']], $program);
        }
    }
}
