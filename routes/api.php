<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BannerController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::pattern('product', '[0-9]+');
    Route::pattern('banner', '[0-9]+');
    Route::pattern('review', '[0-9]+');

    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/banners', [BannerController::class, 'index']);
    Route::get('/banners/{banner}', [BannerController::class, 'show']);
    Route::get('/products/{product}/reviews', [ReviewController::class, 'index']);

    Route::middleware('api.auth')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
    });

    Route::middleware(['api.auth', 'api.shop'])->group(function () {
        Route::get('/banners/manage', [BannerController::class, 'manage']);
        Route::post('/banners', [BannerController::class, 'store']);
        Route::match(['put', 'patch'], '/banners/{banner}', [BannerController::class, 'update']);
        Route::delete('/banners/{banner}', [BannerController::class, 'destroy']);

        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::post('/products/{product}/restore', [ProductController::class, 'restore']);

        Route::middleware('api.product')->group(function () {
            Route::get('/products/{product}', [ProductController::class, 'show']);
            Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update']);
            Route::delete('/products/{product}', [ProductController::class, 'destroy']);

            Route::post('/products/{product}/block', [ProductController::class, 'block']);
            Route::post('/products/{product}/unblock', [ProductController::class, 'unblock']);

            Route::post('/products/{product}/reviews', [ReviewController::class, 'store']);
            Route::match(['put', 'patch'], '/products/{product}/reviews/{review}', [ReviewController::class, 'update']);
            Route::delete('/products/{product}/reviews/{review}', [ReviewController::class, 'destroy']);
            Route::put('/products/{product}/rating', [ReviewController::class, 'setRating']);

            Route::post('/products/{product}/images', [ProductController::class, 'addImages']);
            Route::put('/products/{product}/images', [ProductController::class, 'replaceImages']);
            Route::delete('/products/{product}/images', [ProductController::class, 'deleteImage']);

            Route::post('/products/{product}/videos', [ProductController::class, 'addVideos']);
            Route::put('/products/{product}/videos', [ProductController::class, 'replaceVideos']);
            Route::delete('/products/{product}/videos', [ProductController::class, 'deleteVideo']);
        });
    });
});
