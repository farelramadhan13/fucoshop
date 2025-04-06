<?php  
use Illuminate\Support\Facades\Route;
use App\Http\Controllers;

Route::post('orders', [Controllers\OrderController::class, 'store'])->name('orders.store');
Route::post('orders/notification', [Controllers\OrderController::class, 'notification'])->name('orders.notification');
