<?php

namespace App\Http\Controllers\Api\Cart;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\StoreCartRequest;
use App\Http\Requests\Cart\UpdateCartRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Services\CartService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected CartService $cartService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $items = $this->cartService->getCart($request->user());
        $totals = $this->cartService->getCartTotal($request->user());

        return $this->successResponse([
            'items' => CartResource::collection($items),
            'total' => $totals['subtotal'],
        ]);
    }

    public function store(StoreCartRequest $request): JsonResponse
    {
        $item = $this->cartService->addItem($request->user(), $request->validated());

        return $this->successResponse(
            new CartResource($item),
            'Item added to cart.',
            201
        );
    }

    public function update(UpdateCartRequest $request, Cart $cart): JsonResponse
    {
        $item = $this->cartService->updateItem($request->user(), $cart, $request->validated());

        return $this->successResponse(
            new CartResource($item),
            'Cart updated successfully.'
        );
    }

    public function destroy(Request $request, Cart $cart): JsonResponse
    {
        $this->cartService->removeItem($request->user(), $cart);

        return $this->successResponse(null, 'Item removed from cart.');
    }

    public function clear(Request $request): JsonResponse
    {
        $this->cartService->clearCart($request->user());

        return $this->successResponse(null, 'Cart cleared.');
    }
}