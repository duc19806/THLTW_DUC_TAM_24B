<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/categories', \App\Http\Controllers\Api\CategoryController::class);
Route::get('/categories/slug/{slug}', [\App\Http\Controllers\Api\CategoryController::class, 'slug']);
Route::get('/categories/{id}', [\App\Http\Controllers\Api\CategoryController::class, 'show']);

Route::apiResource('/brands', \App\Http\Controllers\Api\BrandController::class);
Route::get('/brands/slug/{slug}', [\App\Http\Controllers\Api\BrandController::class, 'slug']);
Route::get('/brands/{id}', [\App\Http\Controllers\Api\BrandController::class, 'show']);

Route::apiResource('/products', \App\Http\Controllers\Api\ProductController::class);
Route::get('/products/slug/{slug}', [\App\Http\Controllers\Api\ProductController::class, 'slug']);
Route::get('/products/{id}', [\App\Http\Controllers\Api\ProductController::class, 'show']);