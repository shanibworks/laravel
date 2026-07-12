<?php

namespace App\Services;

use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class WishlistService
{
    public function getWishlist(User $user): Collection
    {
        return Wishlist::with('product.category')
            ->where('user_id', $user->id)
            ->get();
    }

    public function addItem(User $user, int $productId): Wishlist
    {
        $exists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'product_id' => ['Product is already in your wishlist.'],
            ]);
        }

        return Wishlist::create([
            'user_id'    => $user->id,
            'product_id' => $productId,
        ])->load('product.category');
    }

    public function removeItem(User $user, Wishlist $wishlist): void
    {
        if ($wishlist->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'wishlist' => ['Wishlist item not found.'],
            ]);
        }

        $wishlist->delete();
    }
}