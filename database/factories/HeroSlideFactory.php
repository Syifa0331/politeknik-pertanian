<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'eyebrow' => fake()->words(3, true),
            'title' => rtrim(fake()->sentence(8), '.'),
            'description' => fake()->paragraphs(2, true),
            'image' => 'images/hero-campus-agri.jpg',
            'image_alt' => fake()->sentence(6),
            'primary_cta_label' => 'Jelajahi Produk Kampus',
            'primary_cta_url' => '/produk',
            'secondary_cta_label' => 'Profil & Program Studi',
            'secondary_cta_url' => '/profil',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
