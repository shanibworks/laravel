<?php

namespace App\Http\Controllers\Api\Wishlist;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wishlist\StoreWishlistRequest;
use App\Http\Resources\WishlistResource;
use App\Models\Wishlist;
use App\Services\WishlistService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected WishlistService $wishlistService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $items = $this->wishlistService->getWishlist($request->user());

        return $this->successResponse([
            'items' => WishlistResource::collection($items),
        ]);
    }

    public function store(StoreWishlistRequest $request): JsonResponse
    {
        $item = $this->wishlistService->addItem($request->user(), $request->validated()['product_id']);

        return $this->successResponse(
            new WishlistResource($item),
            'Item added to wishlist.',
            201
        );
    }

    public function destroy(Request $request, Wishlist $wishlist): JsonResponse
    {
        $this->wishlistService->removeItem($request->user(), $wishlist);

        return $this->successResponse(null, 'Item removed from wishlist.');
    }
}