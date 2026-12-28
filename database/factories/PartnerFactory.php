<?php

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Partner>
 */
class PartnerFactory extends Factory
{
    public function definition(): array
    {
        $name = 'PT ' . fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'field' => fake()->randomElement([
                'Pertambangan & Energi',
                'Telekomunikasi & TI',
                'Konstruksi & Infrastruktur',
                'Perbankan Daerah',
                'Ketenagalistrikan',
            ]),
            'logo' => null,
            'description' => fake()->paragraph(),
            'website' => fake()->url(),
            'location' => 'Banjarmasin',
            'since_year' => fake()->numberBetween(2015, 2025),
            'is_active' => true,
        ];
    }
}
