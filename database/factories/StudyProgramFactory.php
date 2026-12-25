<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucwords(fake()->unique()->words(3, true)),
            'degree' => fake()->randomElement(['D3', 'D4']),
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali']),
            'icon' => fake()->randomElement(['potted_plant', 'storefront', 'pets', 'water', 'school']),
            'summary' => fake()->sentence(10),
            'description' => fake()->paragraphs(2, true),
            'competencies' => fake()->sentences(3),
            'sort_order' => 0,
        ];
    }
}
