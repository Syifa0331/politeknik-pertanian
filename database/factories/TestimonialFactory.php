<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quote' => '"'.fake()->sentence(16).'"',
            'name' => fake()->name(),
            'role' => fake()->randomElement(['Alumni', 'Orang Tua Mahasiswa', 'Mitra Koperasi']),
            'sort_order' => 0,
        ];
    }
}
