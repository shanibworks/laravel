<?php

namespace App\Http\Controllers\Api\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $products = $this->productService->list($request->all());

        return $this->successResponse([
            'products'   => ProductResource::collection($products),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'per_page'     => $products->perPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $product = $this->productService->show($id);

        return $this->successResponse(new ProductResource($product));
    }

    public function showBySlug(string $slug): JsonResponse
    {
        $product = $this->productService->showBySlug($slug);

        return $this->successResponse(new ProductResource($product));
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->store($request->validated());

        return $this->successResponse(
            new ProductResource($product),
            'Product created successfully.',
            201
        );
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $product = $this->productService->update($product, $request->validated());

        return $this->successResponse(
            new ProductResource($product),
            'Product updated successfully.'
        );
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->productService->destroy($product);

        return $this->successResponse(null, 'Product deleted successfully.');
    }
}