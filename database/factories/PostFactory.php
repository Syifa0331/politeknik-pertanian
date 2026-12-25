<?php

namespace Database\Factories;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => PostType::Berita,
            'title' => rtrim(fake()->unique()->sentence(6), '.'),
            'category' => fake()->randomElement(['Akademik', 'Kemitraan', 'Unit Usaha', 'Kemahasiswaan']),
            'excerpt' => fake()->sentence(14),
            'body' => implode("\n\n", fake()->paragraphs(3)),
            'image' => null,
            'image_alt' => null,
            'author_name' => fake()->name(),
            'published_at' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => PostType::Berita,
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => PostType::Pengumuman,
            'category' => 'Pengumuman',
        ]);
    }
}
