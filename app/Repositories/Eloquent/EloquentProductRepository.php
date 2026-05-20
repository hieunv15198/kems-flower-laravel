<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class EloquentProductRepository implements ProductRepositoryInterface
{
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

    public function getFeatured(int $limit = 8): Collection
    {
        return $this->baseCatalogQuery()
            ->where('is_featured', true)
            ->limit($limit)
            ->get();
    }

    protected function baseCatalogQuery(): Builder
    {
        return Product::query()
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
