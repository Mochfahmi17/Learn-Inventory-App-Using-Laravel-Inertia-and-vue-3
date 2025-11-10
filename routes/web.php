<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/create', [ItemController::class, 'add'])->name('items.add');
    Route::post('/items/create', [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{id}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::patch('/items/{id}/edit', [ItemController::class, 'update'])->name('items.update');
    Route::get('items/{id}/edit-stock', [ItemController::class, 'editStock'])->name('items.editStock');
    Route::patch('items/{id}/edit-stock', [ItemController::class, 'updateStock'])->name('items.updateStock');
    Route::get('items/{id}/stock-card', [ItemController::class, 'viewStockCard'])->name('items.viewStockCard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'index')->name('login');
    Route::post('/login', 'login')->name('login.post');
});
