<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function paginatePublished(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function findPublishedBySlug(string $slug): Product;

    /**
     * @return Collection<int, Product>
     */
    public function getFeatured(int $limit = 8): Collection;
}
