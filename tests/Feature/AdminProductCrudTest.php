<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_api_returns_the_product_list(): void
    {
        Product::factory()->create([
            'name' => 'Hoa mo dau',
            'slug' => 'hoa-mo-dau',
        ]);

        $response = $this->getJson('/api/admin/products');

        $response->assertOk();
        $response->assertJsonPath('data.0.name', 'Hoa mo dau');
    }

    public function test_admin_api_can_create_a_product(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/api/admin/products', [
            'category_id' => $category->id,
            'name' => 'Bo hoa luxury',
            'slug' => '',
            'sku' => 'KEM-CRUD-001',
            'short_description' => 'Mo ta ngan',
            'description' => 'Mo ta day du cho san pham',
            'price' => 500000,
            'sale_price' => 450000,
            'stock' => 10,
            'status' => 'active',
            'is_featured' => true,
        ]);

        $response->assertCreated();
        $response->assertJsonPath('data.name', 'Bo hoa luxury');

        $this->assertDatabaseHas('products', [
            'name' => 'Bo hoa luxury',
            'sku' => 'KEM-CRUD-001',
            'status' => 'active',
        ]);
    }

    public function test_admin_api_can_update_a_product(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Ten cu',
            'sku' => 'KEM-CRUD-002',
            'status' => 'draft',
        ]);

        $response = $this->putJson('/api/admin/products/' . $product->id, [
            'category_id' => $category->id,
            'name' => 'Ten moi',
            'slug' => 'ten-moi',
            'sku' => 'KEM-CRUD-002',
            'short_description' => 'Da cap nhat',
            'description' => 'Noi dung da cap nhat',
            'price' => 650000,
            'sale_price' => 600000,
            'stock' => 22,
            'status' => 'active',
            'is_featured' => true,
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.slug', 'ten-moi');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Ten moi',
            'slug' => 'ten-moi',
            'stock' => 22,
            'status' => 'active',
        ]);
    }

    public function test_admin_api_can_delete_a_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson('/api/admin/products/' . $product->id);

        $response->assertOk();
        $response->assertJsonPath('message', 'Xóa sản phẩm thành công.');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
