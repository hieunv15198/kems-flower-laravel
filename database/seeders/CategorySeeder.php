<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            'Hoa sinh nhật',
            'Hoa khai trương',
            'Hoa cưới',
            'Hoa tốt nghiệp',
            'Hoa chúc mừng',
            'Hoa chia buồn',
        ];

        foreach ($categories as $index => $name) {
            Category::query()->create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => "Danh mục {$name} dành cho các dịp phù hợp tại Kem's Flower.",
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
