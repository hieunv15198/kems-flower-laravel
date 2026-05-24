<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseController
{
    public function __construct(
        private readonly ProductService $productService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $products = $this->productService->getCatalogPageData($request->query());

        return $this->success(
            ProductResource::collection($products->getCollection()),
            'Lấy danh sách sản phẩm thành công.',
            200,
            [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
            [
                'links' => [
                    'first' => $products->url(1),
                    'last' => $products->url($products->lastPage()),
                    'prev' => $products->previousPageUrl(),
                    'next' => $products->nextPageUrl(),
                ],
            ]
        );
    }

    public function featured(): JsonResponse
    {
        $products = $this->productService->getFeaturedProducts(4);

        return $this->success(
            ProductResource::collection($products),
            'Lấy sản phẩm nổi bật thành công.'
        );
    }

    public function show(string $slug): JsonResponse
    {
        $product = $this->productService->getProductDetail($slug);

        return $this->success(
            new ProductResource($product),
            'Lấy chi tiết sản phẩm thành công.'
        );
    }
}
