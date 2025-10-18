<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::middleware('vendor')->group(function () {
        Route::post('/products', [ProductController::class, 'store']); // Vendor add
    });

    Route::middleware('admin')->group(function () {
        Route::put('/products/approve', [ProductController::class, 'approve']); // Admin approve
    });

    Route::get('/products', [ProductController::class, 'index']); // Users view all approved
});
