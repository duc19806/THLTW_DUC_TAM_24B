<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/categories', \App\Http\Controllers\Api\CategoryController::class);
Route::get('/categories/slug/{slug}', [\App\Http\Controllers\Api\CategoryController::class, 'slug']);
Route::get('/categories/{id}', [\App\Http\Controllers\Api\CategoryController::class, 'show']);