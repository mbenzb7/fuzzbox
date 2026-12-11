<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FigureController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;

Route::redirect('/', '/figures');

// 🔐 ล็อกอิน / ล็อกเอาต์
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🔒 จัดการสินค้า (ต้องล็อกอิน)
Route::resource('figures', FigureController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

// 🌍 ดูสินค้า (ทุกคน)
Route::resource('figures', FigureController::class)
    ->only(['index', 'show']);

Route::post('/orders', [OrderController::class, 'store']);

Route::inertia('/cart', 'Cart');

Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
});