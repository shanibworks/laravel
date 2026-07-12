<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getCart(User $user): Collection
    {
        return Cart::with('product.category')
            ->where('user_id', $user->id)
            ->get();
    }

    public function addItem(User $user, array $data): Cart
    {
        $product = Product::findOrFail($data['product_id']);

        if (!$product->is_active) {
            throw ValidationException::withMessages([
                'product' => ['This product is no longer available.'],
            ]);
        }

        if ($product->stock_quantity < $data['quantity']) {
            throw ValidationException::withMessages([
                'product' => ['Insufficient stock. Available: ' . $product->stock_quantity],
            ]);
        }

        $existing = Cart::where('user_id', $user->id)
            ->where('product_id', $data['product_id'])
            ->first();

        if ($existing) {
            $newQuantity = $existing->quantity + $data['quantity'];

            if ($product->stock_quantity < $newQuantity) {
                throw ValidationException::withMessages([
                    'product' => ['Insufficient stock for total quantity. Available: ' . $product->stock_quantity],
                ]);
            }

            $existing->update([
                'quantity' => $newQuantity,
            ]);
            return $existing->fresh()->load('product.category');
        }

        return Cart::create([
            'user_id'    => $user->id,
            'product_id' => $data['product_id'],
            'quantity'   => $data['quantity'],
        ])->load('product.category');
    }

    public function updateItem(User $user, Cart $cart, array $data): Cart
    {
        if ($cart->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'cart' => ['Cart item not found.'],
            ]);
        }

        $cart->update($data);
        return $cart->fresh()->load('product.category');
    }

    public function removeItem(User $user, Cart $cart): void
    {
        if ($cart->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'cart' => ['Cart item not found.'],
            ]);
        }

        $cart->delete();
    }

    public function clearCart(User $user): void
    {
        Cart::where('user_id', $user->id)->delete();
    }

    public function getCartTotal(User $user): array
    {
        $items = Cart::with('product')
            ->where('user_id', $user->id)
            ->get();

        $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity);
        $totalItems = $items->sum('quantity');

        return [
            'subtotal'    => (float) $subtotal,
            'total_items' => $totalItems,
            'items_count' => $items->count(),
        ];
    }
}