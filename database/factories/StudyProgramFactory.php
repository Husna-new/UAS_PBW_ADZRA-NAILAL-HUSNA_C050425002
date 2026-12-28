<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'slug' => Str::slug($name),
            'code' => 'JURUSAN ' . strtoupper(fake()->words(2, true)),
            'name' => $name,
            'degree' => fake()->randomElement(['D3', 'D4', 'D3 & D4']),
            'description' => fake()->paragraph(),
            'focus' => [fake()->words(2, true), fake()->words(2, true)],
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
