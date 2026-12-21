<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => Str::title(fake()->words(3, true)),
            'sku' => 'FB-'.Str::upper(fake()->unique()->bothify('???-####')),
            'description' => fake()->sentence(12),
            'category' => fake()->randomElement([
                'T-Shirts',
                'Hoodies',
                'Jackets',
                'Denim',
                'Shorts',
                'Accessories',
                'Footwear',
            ]),
            'price' => fake()->randomFloat(2, 299, 4999),
            'stock' => fake()->numberBetween(0, 120),
            'is_active' => fake()->boolean(85),
        ];
    }

    /**
     * Indicate that the product is not available for sale.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the product is out of stock.
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes): array => [
            'stock' => 0,
        ]);
    }
}
