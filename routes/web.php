<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin Panel Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', function () {
        return view('admin.auth.login');
    })->name('admin.login');

    // Dashboard placeholder (will be protected by JS redirect if no token)
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    // Catch-all for other admin routes (handled by JS routing or separate views)
    Route::get('/{any}', function () {
        return view('admin.dashboard'); // acts as a base layout entry point
    })->where('any', '.*');
});
