<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'slug' => Str::slug($name),
            'name' => $name,
            'category' => 'Laboratorium Vokasi',
            'description' => fake()->paragraph(),
            'image' => '/images/fasilitas_bengkel.jpg',
            'highlights' => [fake()->words(2, true), fake()->words(2, true)],
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
