<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = Category::query()->get();

        $categories->each(function (Category $category): void {
            Product::factory()
                ->count(8)
                ->for($category)
                ->create()
                ->each(function (Product $product): void {
                    $product->images()->createMany([
                        [
                            'path' => 'products/' . $product->slug . '-1.jpg',
                            'alt_text' => $product->name . ' - hinh chinh',
                            'sort_order' => 1,
                            'is_primary' => true,
                        ],
                        [
                            'path' => 'products/' . $product->slug . '-2.jpg',
                            'alt_text' => $product->name . ' - hinh phu',
                            'sort_order' => 2,
                            'is_primary' => false,
                        ],
                    ]);
                });
        });
    }
}
