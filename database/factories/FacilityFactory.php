<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucwords(fake()->unique()->words(3, true)),
            'icon' => fake()->randomElement(['solar_power', 'grass', 'biotech', 'science', 'warehouse', 'waves']),
            'summary' => fake()->sentence(8),
            'description' => fake()->paragraphs(2, true),
            'image' => null,
            'specs' => fake()->words(3),
            'sort_order' => 0,
        ];
    }
}
