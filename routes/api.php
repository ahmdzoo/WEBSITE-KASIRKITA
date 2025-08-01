<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LayananLaundryController;
use App\Http\Controllers\StokBahanController;

// 🔓 Public Routes (tanpa autentikasi)
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/register-owner', [AuthController::class, 'registerOwner']);

// 🔐 Protected Routes (dengan autentikasi Sanctum)
Route::middleware(['auth:sanctum'])->group(function () {

    // 🔐 Info user login
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // ✅ Umum (semua role yang sudah login)
    Route::get('/outlets', [OutletController::class, 'index']);
    Route::post('/outlets', [OutletController::class, 'store']);

    // ✅ Role: Owner
    Route::middleware(['role:owner'])->group(function () {
        Route::get('/outlet/owned', [OutletController::class, 'getOwnedOutlets']);
    });

    // ✅ Role: Admin
    Route::prefix('admin')->middleware('role:admin')->group(function () {

        // Role: Kasir
        Route::prefix('kasir')->middleware('role:kasir')->group(function () {
            Route::get('/dashboard', fn() => response()->json(['message' => 'Halo Kasir']));
        });

        // Role: Kurir
        Route::prefix('kurir')->middleware('role:kurir')->group(function () {
            Route::get('/dashboard', fn() => response()->json(['message' => 'Halo Kurir']));
        });

        // Role: Produksi
        Route::prefix('produksi')->middleware('role:produksi')->group(function () {
            Route::get('/dashboard', fn() => response()->json(['message' => 'Halo Produksi']));
        });

        // Role: Pelanggan
        Route::prefix('pelanggan')->middleware('role:pelanggan')->group(function () {
            Route::get('/dashboard', fn() => response()->json(['message' => 'Halo Pelanggan']));
        });

    });
});