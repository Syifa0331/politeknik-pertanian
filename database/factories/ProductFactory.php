<?php

namespace Database\Factories;

use App\Enums\ProductAvailability;
use App\Enums\ProductCategory;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucwords(fake()->unique()->words(3, true)),
            'business_unit' => 'Unit '.ucwords(fake()->words(2, true)),
            'category' => fake()->randomElement(ProductCategory::cases()),
            'description' => fake()->paragraphs(2, true),
            'price' => fake()->numberBetween(5, 150) * 1000,
            'unit' => fake()->randomElement(['kg', 'tray', 'pak', 'botol', 'ikat', 'bungkus']),
            'availability' => ProductAvailability::Tersedia,
            'image' => null,
            'whatsapp_number' => '62812'.fake()->numerify('######'),
            'is_featured' => false,
            'is_published' => false,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'availability' => ProductAvailability::Habis,
        ]);
    }

    public function forCategory(ProductCategory $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => $category,
        ]);
    }
}
