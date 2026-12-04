<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers;

Route::get('/', [Controllers\HomeController::class, 'index'])->name('home.index');
Route::get('/{game}', [Controllers\HomeController::class, 'show'])->name('home.show');

Route::get('orders/history', [Controllers\OrderController::class, 'history'])->name('orders.history');

Route::middleware('auth')->prefix('admin/')->group(function () {
    Route::post('logout', [Controllers\AuthController::class, 'logout'])->name('logout');

    Route::get('dashboard', function() {
        return view('admin.index');
    })->name('admin.index');

    Route::resource('games', Controllers\GameController::class);

    Route::resource('packages', Controllers\PackageController::class)->except(['show', 'create']);
    Route::get('packages/game/{game}', [Controllers\PackageController::class, 'show'])->name('packages.show');
    Route::get('packages/game/{game}/create', [Controllers\PackageController::class, 'create'])->name('packages.create');

    Route::resource('reports', Controllers\ReportController::class)->only(['index', 'show']);
});

Route::middleware('guest')->prefix('admin/')->group(function() {

    Route::get('login', [Controllers\AuthController::class, 'loginView'])->name('loginView');
    Route::post('login', [Controllers\AuthController::class, 'login'])->name('login');
});