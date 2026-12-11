<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FigureController;
use Illuminate\Support\Facades\Route;

// 🔓 ใครก็เรียกได้
Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('figures', FigureController::class)->only(['index', 'show']);

// 🔒 ต้องมี token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('figures', FigureController::class)->except(['index', 'show']);   // 👈 เพิ่ม
});