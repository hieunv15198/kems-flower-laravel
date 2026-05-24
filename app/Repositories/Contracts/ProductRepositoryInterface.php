<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function paginatePublished(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function findPublishedBySlug(string $slug): Product;

    public function paginateForAdmin(int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): Product;

    public function create(array $attributes): Product;

    public function update(Product $product, array $attributes): Product;

    public function delete(Product $product): void;

    public function slugExists(string $slug, ?int $ignoreProductId = null): bool;

    /**
     * @return Collection<int, Product>
     */
    public function getFeatured(int $limit = 8): Collection;
}
