<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'author_id' => fn () => User::factory()->create()->id,
            'title' => $title,
            'slug' => Str::slug($title),
            'type' => 'berita',
            'category' => 'Kemitraan Industri',
            'excerpt' => fake()->sentence(),
            'body' => fake()->paragraphs(3, true),
            'image' => '/images/berita_kemitraan.jpg',
            'is_published' => true,
            'published_at' => now(),
        ];
    }

    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'pengumuman',
            'category' => 'Pengumuman',
            'image' => null,
        ]);
    }
}
