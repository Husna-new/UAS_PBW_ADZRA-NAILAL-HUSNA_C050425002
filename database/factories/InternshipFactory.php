<?php

namespace Database\Factories;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Internship>
 */
class InternshipFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->jobTitle();

        return [
            'partner_id' => Partner::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'location' => 'Banjarmasin',
            'study_program' => 'Teknik Informatika & Elektronika',
            'duration' => '6 bulan',
            'quota' => fake()->numberBetween(2, 15),
            'description' => fake()->paragraphs(2, true),
            'requirements' => [fake()->sentence(), fake()->sentence()],
            'benefits' => ['Uang saku bulanan', 'Sertifikat magang'],
            'deadline' => fake()->dateTimeBetween('+1 month', '+6 months')->format('Y-m-d'),
            'status' => 'Dibuka',
            'contact_email' => 'magang@poliban.ac.id',
            'apply_url' => null,
            'is_active' => true,
        ];
    }
}
