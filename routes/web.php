<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;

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
   Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy'); 
});