<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductTest extends TestCase
{
    public function test_it_returns_sale_price_when_available(): void
    {
        $product = new Product([
            'price' => 500000,
            'sale_price' => 450000,
            'stock' => 10,
            'status' => 'active',
        ]);

        $this->assertSame(450000.0, $product->getDisplayPrice());
    }

    public function test_it_returns_regular_price_when_sale_price_is_missing(): void
    {
        $product = new Product([
            'price' => 500000,
            'sale_price' => null,
            'stock' => 10,
            'status' => 'active',
        ]);

        $this->assertSame(500000.0, $product->getDisplayPrice());
    }

    public function test_it_knows_when_the_product_is_in_stock(): void
    {
        $activeProduct = new Product([
            'stock' => 5,
            'status' => 'active',
        ]);

        $draftProduct = new Product([
            'stock' => 5,
            'status' => 'draft',
        ]);

        $emptyProduct = new Product([
            'stock' => 0,
            'status' => 'active',
        ]);

        $this->assertTrue($activeProduct->isInStock());
        $this->assertFalse($draftProduct->isInStock());
        $this->assertFalse($emptyProduct->isInStock());
    }
}
