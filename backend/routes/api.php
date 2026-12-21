<?php

use App\Http\Controllers\Api\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MemberAuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ---- CÔNG KHAI ----
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/slug/{slug}', [CategoryController::class, 'slug']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

Route::get('/brands', [BrandController::class, 'index']);
Route::get('/brands/slug/{slug}', [BrandController::class, 'slug']);
Route::get('/brands/{id}', [BrandController::class, 'show']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/slug/{slug}', [ProductController::class, 'slug']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// ---- TRA CỨU ĐƠN HÀNG CÔNG KHAI ----
Route::get('/orders/lookup', [OrderController::class, 'lookup']);

// ---- THÀNH VIÊN ----
Route::prefix('auth')->group(function () {
    Route::post('/register', [MemberAuthController::class, 'register']);
    Route::post('/login', [MemberAuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/send-otp', [MemberAuthController::class, 'sendOtp'])->middleware('throttle:5,1');
    Route::post('/verify-otp', [MemberAuthController::class, 'verifyOtp']);
    Route::post('/reset-password', [MemberAuthController::class, 'resetPassword']);

    Route::middleware(['auth:sanctum', 'user.type:member'])->group(function () {
        Route::post('/logout', [MemberAuthController::class, 'logout']);
        Route::get('/me', [MemberAuthController::class, 'me']);
        Route::put('/profile', [MemberAuthController::class, 'updateProfile']);
    });
});

// ---- ĐƠN HÀNG (THÀNH VIÊN ĐÃ ĐĂNG NHẬP) ----
Route::middleware(['auth:sanctum', 'user.type:member'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show'])->whereNumber('id');
    Route::patch('/orders/{id}/cancel', [OrderController::class, 'cancel'])->whereNumber('id');
});

// ---- QUẢN TRỊ ----
Route::prefix('admin')->middleware(['auth:sanctum', 'user.type:admin'])->group(function () {
    // Danh mục
    Route::get('categories/trash', [AdminCategoryController::class, 'trash']);
    Route::patch('categories/{id}/restore', [AdminCategoryController::class, 'restore']);
    Route::delete('categories/{id}/force', [AdminCategoryController::class, 'forceDestroy']);
    Route::apiResource('categories', AdminCategoryController::class);

    // Thương hiệu
    Route::get('brands/trash', [AdminBrandController::class, 'trash']);
    Route::patch('brands/{id}/restore', [AdminBrandController::class, 'restore']);
    Route::delete('brands/{id}/force', [AdminBrandController::class, 'forceDestroy']);
    Route::apiResource('brands', AdminBrandController::class);

    // Sản phẩm
    Route::get('products/trash', [AdminProductController::class, 'trash']);
    Route::patch('products/{id}/restore', [AdminProductController::class, 'restore']);
    Route::delete('products/{id}/force', [AdminProductController::class, 'forceDestroy']);
    Route::apiResource('products', AdminProductController::class);

    // Đơn hàng / Hóa đơn
    Route::get('orders', [AdminOrderController::class, 'index']);
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->whereNumber('order');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->whereNumber('order');
    Route::patch('orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->whereNumber('order');
});