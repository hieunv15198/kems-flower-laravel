<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\BaseRepository;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class EloquentProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function paginatePublished(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->baseCatalogQuery()
            ->when(
                filled($filters['category'] ?? null),
                fn (Builder $query) => $query->whereHas(
                    'category',
                    fn (Builder $categoryQuery) => $categoryQuery->where('slug', $filters['category'])
                )
            )
            ->when(
                filled($filters['search'] ?? null),
                fn (Builder $query) => $query->where('name', 'like', '%' . trim($filters['search']) . '%')
            )
            ->when(
                filled($filters['min_price'] ?? null),
                fn (Builder $query) => $query->where('price', '>=', (float) $filters['min_price'])
            )
            ->when(
                filled($filters['max_price'] ?? null),
                fn (Builder $query) => $query->where('price', '<=', (float) $filters['max_price'])
            )
            ->tap(fn (Builder $query) => $this->applySorting($query, $filters['sort'] ?? null))
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findPublishedBySlug(string $slug): Product
    {
        return $this->baseCatalogQuery()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function paginateForAdmin(int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()
            ->with(['category', 'primaryImage'])
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): Product
    {
        /** @var Product $product */
        $product = $this->query()
            ->with(['category', 'images', 'primaryImage'])
            ->findOrFail($id);

        return $product;
    }

    public function create(array $attributes): Product
    {
        /** @var Product $product */
        $product = $this->createModel($attributes);

        return $product;
    }

    public function update(Product $product, array $attributes): Product
    {
        /** @var Product $updatedProduct */
        $updatedProduct = $this->updateModel($product, $attributes);

        return $updatedProduct;
    }

    public function delete(Product $product): void
    {
        $this->deleteModel($product);
    }

    public function getFeatured(int $limit = 8): Collection
    {
        return $this->baseCatalogQuery()
            ->where('is_featured', true)
            ->limit($limit)
            ->get();
    }

    public function slugExists(string $slug, ?int $ignoreProductId = null): bool
    {
        return $this->query()
            ->when($ignoreProductId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreProductId))
            ->where('slug', $slug)
            ->exists();
    }

    protected function baseCatalogQuery(): Builder
    {
        return $this->query()
            ->with(['category', 'primaryImage', 'images'])
            ->where('status', 'active')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    protected function applySorting(Builder $query, ?string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc' => $query->orderBy('name'),
            default => $query->latest('published_at'),
        };
    }
}
