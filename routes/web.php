<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FigureController;
use App\Http\Controllers\AuthController;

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