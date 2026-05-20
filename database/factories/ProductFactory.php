<?php

namespace Database\Factories;

use App\Models\Category;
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
        $name = 'Hoa ' . Str::title(fake()->unique()->words(fake()->numberBetween(2, 4), true));
        $price = fake()->numberBetween(250000, 1500000);
        $hasSalePrice = fake()->boolean(35);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(10, 999),
            'sku' => 'KEM-' . fake()->unique()->numerify('######'),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(3, true),
            'price' => $price,
            'sale_price' => $hasSalePrice ? fake()->numberBetween(200000, $price) : null,
            'stock' => fake()->numberBetween(0, 100),
            'status' => 'active',
            'is_featured' => fake()->boolean(25),
            'published_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn () => [
            'is_featured' => true,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => [
            'stock' => 0,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }
}
