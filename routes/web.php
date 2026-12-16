<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('dashboard');
    Route::resource('movements', MovementController::class)->only('create', 'store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(EnsureRole::class.':pemilik')->group(function () {
        Route::get('/laporan', [MovementController::class, 'index'])->name('laporan');
        Route::resource('movements', MovementController::class)->only('edit', 'update', 'destroy');
        Route::resource('products', ProductController::class)->except('index', 'show');
    });
});
