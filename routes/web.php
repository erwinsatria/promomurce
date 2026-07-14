<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', [CatalogController::class, 'index'])->name('home');

// Catalog
Route::get('/catalog/{category:slug}', [CatalogController::class, 'category'])->name('catalog.show');
Route::get('/catalog/{category:slug}/{product:slug}', [CatalogController::class, 'product'])->name('catalog.product');

// Order
Route::get('/order/{product:slug}', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');

// Rating
Route::get('/reviews', [RatingController::class, 'index'])->name('rating.index');
Route::get('/rating/{token}', [RatingController::class, 'show'])->name('rating.show');
Route::post('/rating/{token}', [RatingController::class, 'store'])->name('rating.store');
