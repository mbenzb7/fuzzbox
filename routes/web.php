<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FigureController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/figures');

// 🔐 ล็อกอิน / ล็อกเอาต์
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🛒 ตะกร้า + สั่งซื้อ (ทุกคน)
Route::inertia('/cart', 'Cart');
Route::post('/orders', [OrderController::class, 'store']);

// 🔒 หลังร้าน (ต้องล็อกอิน)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll']);
    Route::post('/notifications/{id}', [NotificationController::class, 'open']);
});

// 🔒 จัดการสินค้า (ต้องล็อกอิน)
Route::resource('figures', FigureController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

// 🌍 ดูสินค้า (ทุกคน)
Route::resource('figures', FigureController::class)
    ->only(['index', 'show']);

if (app()->isLocal()) {
    Route::get('/dev/mail-preview', function () {
        $order = App\Models\Order::latest()->firstOrFail();
        $owner = App\Models\User::where('role', 'owner')->firstOrFail();

        return (new App\Notifications\NewOrderPlaced($order))->toMail($owner);
    });
}