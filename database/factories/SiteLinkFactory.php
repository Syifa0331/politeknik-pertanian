<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_name' => fake()->randomElement(['Sistem Informasi Akademik', 'Layanan & Pengelola']),
            'label' => ucwords(fake()->unique()->words(2, true)),
            'url' => '#',
            'sort_order' => 0,
        ];
    }
}
