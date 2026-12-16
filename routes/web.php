<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\EnsureRole;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('dashboard', [
        'products' => Product::orderBy('name')->get(),
    ]))->name('dashboard');

    Route::get('/laporan', fn () => view('laporan', [
        'movements' => StockMovement::with('product', 'user')->latest()->limit(50)->get(),
    ]))->middleware(EnsureRole::class.':pemilik')->name('laporan');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
