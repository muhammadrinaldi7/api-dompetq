<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public Routes (Tidak butuh token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (Butuh token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    // --- ENDPOINT DOMPETKU ---

    // Categories
    Route::get('/categories', [CategoryController::class, 'index']);

    // Transactions (Menggunakan apiResource untuk otomatis membuat route CRUD)
    // Ini akan men-generate: GET /transactions, POST /transactions, GET /transactions/{id}, DELETE /transactions/{id}
    Route::apiResource('transactions', TransactionController::class)->except(['update']);
});
