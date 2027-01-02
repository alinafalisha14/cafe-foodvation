<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\KelolaMejaController;
use Illuminate\Support\Facades\Route;

// Auth API (publik)
Route::post('/login', [AuthController::class, 'apiLogin']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'apiLogout']);

    // Role Pelanggan (kamu: 3 endpoint x 3 method = 9)
    Route::middleware('role:pelanggan')->group(function () {
        // 1. Bookings
        Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::put('/bookings/{booking}', [BookingController::class, 'update']);
        Route::patch('/bookings/{booking}', [BookingController::class, 'update']);
        Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);

        // 2. Favorites (TODO: sesuaikan nama controller/method kamu)
        Route::get('/favorites', [FavoriteController::class, 'index']);
        Route::post('/favorites', [FavoriteController::class, 'store']);
        Route::put('/favorites/{favorite}', [FavoriteController::class, 'update']);
        Route::patch('/favorites/{favorite}', [FavoriteController::class, 'update']);
        Route::delete('/favorites/{favorite}', [FavoriteController::class, 'destroy']);

        // 3. Reviews (TODO: sesuaikan nama controller/method review kamu)
        Route::get('/reviews', [ReviewController::class, 'index']);
        Route::post('/reviews', [ReviewController::class, 'store']);
        Route::put('/reviews/{review}', [ReviewController::class, 'update']);
        Route::patch('/reviews/{review}', [ReviewController::class, 'update']);
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);
    });

    // Role Admin Resto (Hani: 3 endpoint x 3 method = 9)
    // [TODO - TANYA HANI] Pastikan nilai role di middleware sama dengan DB/seeder ('admin_resto')
    Route::middleware('role:admin_resto')->group(function () {
        // 1. Menus
        Route::get('/menus', [MenuController::class, 'index']);
        Route::post('/menus', [MenuController::class, 'store']);
        Route::put('/menus/{menu}', [MenuController::class, 'update']);
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy']);

        // 2. Rooms
        Route::get('/rooms', [RoomController::class, 'index']);
        Route::post('/rooms', [RoomController::class, 'store']);
        Route::put('/rooms/{room}', [RoomController::class, 'update']);
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy']);

        // 3. Tables (TODO: sesuaikan nama controller/method meja milik Hani)
        Route::get('/kelola-mejas', [KelolaMejaController::class, 'index']);
        Route::post('/kelola-mejas', [KelolaMejaController::class, 'store']);
        Route::put('/kelola-mejas/{kelolaMeja}', [KelolaMejaController::class, 'update']);
        Route::delete('/kelola-mejas/{kelolaMeja}', [KelolaMejaController::class, 'destroy']);
    });
});