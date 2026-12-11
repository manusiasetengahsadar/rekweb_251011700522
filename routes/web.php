<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Khusus admin. Didaftarkan DULUAN supaya /products/create tidak ketangkap /products/{product}
    Route::middleware('role:admin')->group(function () {
        Route::resource('products', ProductController::class)->except(['index', 'show']);
        Route::resource('mahasiswa', MahasiswaController::class)->except(['index', 'show']);
    });

    // Semua user yang sudah login
    Route::resource('products', ProductController::class)->only(['index', 'show']);
    Route::resource('mahasiswa', MahasiswaController::class)->only(['index']);
});

Route::prefix('client/products')->name('client.products.')->group(function () {
    Route::get('/dashboard', [ProductClientController::class, 'dashboard'])
        ->middleware('auth')
        ->name('dashboard');
    Route::get('/', [ProductClientController::class, 'index'])->name('index');
    Route::get('/create', [ProductClientController::class, 'create'])->name('create');
    Route::post('/', [ProductClientController::class, 'store'])->name('store');
    Route::get('/{id}', [ProductClientController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [ProductClientController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ProductClientController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductClientController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/auth.php';