<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'eyebrow' => fake()->words(2, true),
            'title' => $title,
            'description' => fake()->paragraph(),
            'image' => '/images/hero_kampus_poliban.jpg',
            'primary_cta_label' => 'Jelajahi Lowongan Magang',
            'primary_cta_url' => '/internships',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'stats' => null,
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
