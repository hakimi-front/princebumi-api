<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\VendorOwnerController;
use App\Http\Controllers\CouponOwnerController;
use App\Http\Controllers\ReviewController;

Route::get('/vendors', [VendorController::class, 'index']);
Route::get('/vendors/{slug}', [VendorController::class, 'show']);
Route::get('/coupons', [CouponController::class, 'index']);
Route::get('/promos', [PromoController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('my/vendors', VendorOwnerController::class);
    Route::apiResource('my/coupons', CouponOwnerController::class);
    Route::post('/vendors/{vendor}/reviews', [ReviewController::class, 'store']);
});