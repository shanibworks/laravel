<?php

use App\Http\Controllers\Api\Address\AddressController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Cart\CartController;
use App\Http\Controllers\Api\Category\CategoryController;
use App\Http\Controllers\Api\Home\HomeController;
use App\Http\Controllers\Api\Order\OrderController;
use App\Http\Controllers\Api\Product\ProductController;
use App\Http\Controllers\Api\Wishlist\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Home
    Route::get('home', [HomeController::class, 'index']);

    // Public auth routes
    Route::controller(AuthController::class)->prefix('auth')->group(function () {
        Route::post('register', 'register');
        Route::post('login', 'login');
    });

    // Public product & category routes
    Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
    Route::get('products/slug/{slug}', [ProductController::class, 'showBySlug']);
    Route::apiResource('products', ProductController::class)->only(['index', 'show']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::controller(AuthController::class)->prefix('auth')->group(function () {
            Route::post('logout', 'logout');
            Route::get('profile', 'profile');
            Route::post('profile', 'updateProfile');
            Route::post('change-password', 'changePassword');
        });

        // Cart
        Route::get('cart', [CartController::class, 'index']);
        Route::post('cart', [CartController::class, 'store']);
        Route::put('cart/{cart}', [CartController::class, 'update']);
        Route::delete('cart/{cart}', [CartController::class, 'destroy']);
        Route::delete('cart', [CartController::class, 'clear']);

        // Wishlist
        Route::get('wishlist', [WishlistController::class, 'index']);
        Route::post('wishlist', [WishlistController::class, 'store']);
        Route::delete('wishlist/{wishlist}', [WishlistController::class, 'destroy']);

        // Addresses
        Route::apiResource('addresses', AddressController::class)->only(['index', 'store', 'update', 'destroy']);

        // Orders
        Route::get('orders', [OrderController::class, 'index']);
        Route::post('orders', [OrderController::class, 'store']);
        Route::get('orders/{order}', [OrderController::class, 'show']);
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel']);

        // Admin only
        Route::middleware('role:admin')->group(function () {
            Route::apiResource('categories', CategoryController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('products', ProductController::class)->only(['store', 'update', 'destroy']);
        });
    });
});