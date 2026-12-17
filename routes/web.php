<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Grup khusus Admin Resto
Route::middleware(['auth', 'role:admin_resto'])->group(function () {
    Route::resource('menus', MenuController::class);
    Route::resource('rooms', RoomController::class);
    // Nanti Hani tinggal tambahkan route tables di sini
});

// Grup khusus Customer
Route::middleware(['auth', 'role:customer'])->group(function () {
    // Nanti tambahkan route bookings, favorites, dan ratings di sini
});