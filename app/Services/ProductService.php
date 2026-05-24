<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly CategoryRepositoryInterface $categoryRepository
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

    public function getAdminProductList(int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->paginateForAdmin($perPage);
    }

    public function getAdminProduct(int $id): Product
    {
        return $this->productRepository->findById($id);
    }

    /**
     * @return Collection<int, Product>
     */
    public function getFeaturedProducts(int $limit = 8): Collection
    {
        return $this->productRepository->getFeatured($limit);
    }

    /**
     * @return Collection<int, Category>
     */
    public function getActiveCategories(): Collection
    {
        return $this->categoryRepository->getActive();
    }

    public function createProduct(array $payload): Product
    {
        return DB::transaction(function () use ($payload): Product {
            $image = $payload['image'] ?? null;

            unset($payload['image']);

            $payload['slug'] = $this->buildSlug($payload['slug'] ?? null, $payload['name']);
            $payload['published_at'] = $this->normalizePublishedAt($payload['published_at'] ?? null, $payload['status'] ?? 'draft');

            $product = $this->productRepository->create($payload);

            $this->syncPrimaryImage($product, $image);

            return $product->refresh(['category', 'images', 'primaryImage']);
        });
    }

    public function updateProduct(Product $product, array $payload): Product
    {
        return DB::transaction(function () use ($product, $payload): Product {
            $image = $payload['image'] ?? null;

            unset($payload['image']);

            $payload['slug'] = $this->buildSlug($payload['slug'] ?? null, $payload['name'], $product->id);
            $payload['published_at'] = $this->normalizePublishedAt($payload['published_at'] ?? null, $payload['status'] ?? $product->status);

            $product = $this->productRepository->update($product, $payload);

            $this->syncPrimaryImage($product, $image);

            return $product->refresh(['category', 'images', 'primaryImage']);
        });
    }

    public function deleteProduct(Product $product): void
    {
        DB::transaction(function () use ($product): void {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->path);
            }

            $this->productRepository->delete($product);
        });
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

    protected function buildSlug(?string $slug, string $name, ?int $ignoreProductId = null): string
    {
        $baseSlug = Str::slug($slug ?: $name);
        $candidate = $baseSlug;
        $suffix = 1;

        while (
            $this->productRepository->slugExists($candidate, $ignoreProductId)
        ) {
            $candidate = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        return $candidate;
    }

    protected function normalizePublishedAt(mixed $publishedAt, string $status): ?string
    {
        if ($publishedAt) {
            return (string) $publishedAt;
        }

        return $status === 'active' ? now()->toDateTimeString() : null;
    }

    protected function syncPrimaryImage(Product $product, mixed $image): void
    {
        if (! $image instanceof UploadedFile) {
            return;
        }

        if ($product->primaryImage) {
            Storage::disk('public')->delete($product->primaryImage->path);
            $product->primaryImage()->delete();
        }

        $path = $image->store('products', 'public');

        $product->images()->update(['is_primary' => false]);

        $product->images()->create([
            'path' => $path,
            'alt_text' => $product->name,
            'sort_order' => 1,
            'is_primary' => true,
        ]);
    }
}
