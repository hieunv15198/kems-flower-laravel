<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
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
        $products = $this->productService->getAdminProductList((int) $request->integer('per_page', 15));

        return $this->success(
            ProductResource::collection($products->getCollection()),
            'Lấy danh sách sản phẩm admin thành công.',
            200,
            [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        );
    }

    public function show(int $product): JsonResponse
    {
        return $this->success(
            new ProductResource($this->productService->getAdminProduct($product)),
            'Lấy chi tiết sản phẩm thành công.'
        );
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->createProduct($request->validated() + [
            'image' => $request->file('image'),
        ]);

        return $this->success(
            new ProductResource($product),
            'Tạo sản phẩm thành công.',
            201
        );
    }

    public function update(UpdateProductRequest $request, int $product): JsonResponse
    {
        $productModel = $this->productService->getAdminProduct($product);
        $updatedProduct = $this->productService->updateProduct($productModel, $request->validated() + [
            'image' => $request->file('image'),
        ]);

        return $this->success(
            new ProductResource($updatedProduct),
            'Cập nhật sản phẩm thành công.'
        );
    }

    public function destroy(int $product): JsonResponse
    {
        $productModel = $this->productService->getAdminProduct($product);
        $this->productService->deleteProduct($productModel);

        return $this->success(
            null,
            'Xóa sản phẩm thành công.'
        );
    }
}
