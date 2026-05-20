<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {
    }

    public function getCatalogPageData(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->productRepository->paginatePublished(
            $this->normalizeFilters($filters),
            $perPage
        );
    }

    public function getProductDetail(string $slug): Product
    {
        return $this->productRepository->findPublishedBySlug($slug);
    }

    /**
     * @return Collection<int, Product>
     */
    public function getFeaturedProducts(int $limit = 8): Collection
    {
        return $this->productRepository->getFeatured($limit);
    }

    protected function normalizeFilters(array $filters): array
    {
        return [
            'category' => $this->normalizeString($filters['category'] ?? null),
            'search' => $this->normalizeString($filters['search'] ?? null),
            'min_price' => $filters['min_price'] ?? null,
            'max_price' => $filters['max_price'] ?? null,
            'sort' => $this->normalizeString($filters['sort'] ?? null),
        ];
    }

    protected function normalizeString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
