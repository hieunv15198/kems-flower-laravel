<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_only_published_products_in_the_catalog_api(): void
    {
        $category = Category::factory()->create([
            'name' => 'Hoa sinh nhat',
            'slug' => 'hoa-sinh-nhat',
        ]);

        Product::factory()->for($category)->create([
            'name' => 'Bo hoa pastel',
            'slug' => 'bo-hoa-pastel',
            'status' => 'active',
            'published_at' => now()->subDay(),
        ]);

        Product::factory()->for($category)->draft()->create([
            'name' => 'San pham nhap',
            'slug' => 'san-pham-nhap',
        ]);

        $response = $this->getJson('/api/products');

        $response->assertOk();
        $response->assertJsonPath('meta.total', 1);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.slug', 'bo-hoa-pastel');
    }

    public function test_it_returns_product_detail_as_json(): void
    {
        $product = Product::factory()->create([
            'name' => 'Hoa kem signature',
            'slug' => 'hoa-kem-signature',
            'status' => 'active',
            'published_at' => now()->subHour(),
        ]);

        $response = $this->getJson('/api/products/' . $product->slug);

        $response->assertOk();
        $response->assertJsonPath('data.slug', $product->slug);
        $response->assertJsonPath('data.name', $product->name);
        $response->assertJsonPath('data.sku', $product->sku);
    }
}
