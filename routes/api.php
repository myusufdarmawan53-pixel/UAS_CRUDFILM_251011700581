<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\Api\FilmApiController;
use App\Http\Controllers\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint Autentikasi API Sanctum
Route::post('/login', [LoginController::class, 'loginApi']);
Route::post('/register', [LoginController::class, 'register']);

// Endpoint yang dilindungi oleh Bearer Token Sanctum
Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/me', fn (Request $request) => response()->json([
        'success' => true,
        'user' => $request->user(),
    ]));

    // Daftar film bisa dibaca oleh Admin maupun User yang memiliki token aktif
    Route::get('/films', [FilmApiController::class, 'index']);
    Route::get('/films/{film}', [FilmApiController::class, 'show']);

    // Endpoint CRUD Film & Kelola Users dibatasi hanya untuk Admin
    Route::middleware('role:admin')->group(function (): void {
        Route::post('/films', [FilmApiController::class, 'store']);
        Route::match(['put', 'patch'], '/films/{film}', [FilmApiController::class, 'update']);
        Route::delete('/films/{film}', [FilmApiController::class, 'destroy']);

        Route::get('/list-users', [AdminUserController::class, 'getData'])->name('list-users');
        Route::get('/users', [AdminUserController::class, 'getData']);
        Route::post('/users', [AdminUserController::class, 'apiStore']);
        Route::get('/users/{user}', [AdminUserController::class, 'apiShow']);
        Route::match(['put', 'patch'], '/users/{user}', [AdminUserController::class, 'apiUpdate']);
        Route::delete('/users/{user}', [AdminUserController::class, 'apiDestroy']);
    });

    Route::post('/logout', [LoginController::class, 'logoutApi']);
});
