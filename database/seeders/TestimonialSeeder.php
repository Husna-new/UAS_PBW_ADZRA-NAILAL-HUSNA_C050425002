<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Ir. Budi Santoso',
                'role' => 'Human Capital Manager • PT Adaro Indonesia Tbk',
                'quote' => '“Mahasiswa magang dari Poliban memiliki kesiapan teknis yang sangat baik. Dalam dua minggu pertama, mereka sudah mampu membaca diagram kelistrikan dan mengikuti prosedur K3 tambang secara disiplin.”',
                'badge' => 'Mitra Industri',
                'badge_class' => 'bg-accent text-on-accent',
                'sort_order' => 1,
            ],
            [
                'name' => 'Nadia Rahmawati, A.Md.Kom.',
                'role' => 'Alumni D3 Teknik Informatika 2025',
                'quote' => '“Melalui portal magang Poliban, saya diterima magang sebagai Network Engineer di Telkom Witel Kalsel pada semester 6 dan langsung direkrut menjadi staf tetap setelah wisuda.”',
                'badge' => 'Alumni',
                'badge_class' => 'bg-light-primary-container text-light-on-primary-container',
                'sort_order' => 2,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate(['name' => $testimonial['name']], $testimonial);
        }
    }
}
