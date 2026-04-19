<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Socialite;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CountryController;
use App\Http\Controllers\Api\V1\OutletController;
use App\Http\Controllers\Api\V1\VoucherController;
use App\Http\Controllers\Api\V1\DiscountController;
use App\Http\Controllers\Api\V1\UserAddressController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Resources\V1\UserResource;

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public routes
Route::get('/countries', [CountryController::class, 'index']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::get('/outlets', [OutletController::class, 'index']);
Route::get('/vouchers', [VoucherController::class, 'index']);
Route::get('/promotions', [DiscountController::class, 'index']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Media proxy to bypass CORS issues in development
Route::get('/media/{path}', function ($path) {
    $filePath = storage_path("app/public/$path");
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return new UserResource($request->user());
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('user-addresses', UserAddressController::class)->except(['show']);
    Route::apiResource('cart', CartController::class)->except(['show']);
    Route::apiResource('orders', OrderController::class)->only(['index', 'store', 'show']);
});

Route::get('/auth/callback', [AuthController::class, 'handleGoogleCallback']);