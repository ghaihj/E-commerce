<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

Route::controller(UserController::class)->prefix('users')->group(function () {
    Route::get('', 'index');
    Route::get('/{user_id}', 'show');
    Route::patch('/{user_id}/update-role', 'update_role')->middleware('auth:sanctum');
    Route::delete('/{user_id}', 'destroy')->middleware('auth:sanctum');
});

Route::controller(ProfileController::class)->prefix('users')->group(function () {
    Route::get('/{user_id}/profile', 'user_profile');
    Route::post('/{user_id}/profile', 'store')->middleware('auth:sanctum');
    Route::patch('/{profile_id}/profile', 'update')->middleware('auth:sanctum');
    Route::delete('/{profile_id}/profile', 'destroy')->middleware('auth:sanctum');
});

Route::controller(ProductController::class)->prefix('/products')->group(function () {
    Route::get('/', 'indes');
    Route::get('/tags', 'products_tags');
    Route::get('/{product_id}', 'show');
    Route::get('/{product_id}/tag', 'get_product_tag');
    Route::post('/{tag_id}/{market_id}', 'store')->middleware('auth:sanctum');
    Route::patch('/{product_id}', 'update')->middleware('auth:sanctum');
    Route::delete('/{product_id}', 'destroy')->middleware('auth:sanctum');
});

Route::controller(TagController::class)->group(function () {
    Route::get('', 'index');
    Route::get('/{tag_id}', 'show');
    Route::get('/{tag_id}/products', 'tag_products');
    Route::post('/', 'store')->middleware('auth:sanctum');
    Route::patch('/{tag_id}', 'update')->middleware('auth:sanctum');
    Route::delete('/{tag_id}', 'destroy')->middleware('auth:sanctum');
});

Route::controller(OrderController::class)->prefix('/orders')->group(function () {
    Route::get('', 'index')->middleware('auth:sanctum');
    Route::get('/{order_id}', 'show')->middleware('auth:sanctum');
    Route::post('/', 'store')->middleware('auth:sanctum');
    Route::get('/{order_id}/products', 'get_order_products')->middleware('auth:sanctum');
    Route::post('/{order_id}/add_products', 'add_product_to_order')->middleware('auth:sanctum');
    Route::delete('/{order_id}/delete_products', 'delete_product_from_order')->middleware('auth:sanctum');
});

Route::controller(MarketController::class)->prefix('/markets')->group(function () {
    Route::get('', 'index');
    Route::get('/products', 'markets_products');
    Route::get('/reviews', 'markets_reviews');
    Route::get('/{market_id}', 'show');
    Route::get('/{market_id}/reviews', 'get_reviews_market');
    Route::get('/{market_id}/products', 'get_products_market');
    Route::post('/', 'store')->middleware('auth:sanctum');
    Route::post('/{market_id}/reviews', 'add_reviews_to_market')->middleware('auth:sanctum');
});

Route::controller(ReviewController::class)->prefix('reviews')->group(function () {
    Route::get('', 'index');
    Route::get('/{review_id}', 'show');
    Route::patch('/{review_id}', 'update')->middleware('auth:sanctum');
    Route::delete('/{review_id}', 'destroy')->middleware('auth:sanctum');
});
