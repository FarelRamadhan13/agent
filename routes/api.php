<?php

use App\Http\Controllers;
use Illuminate\Support\Facades\Route;

Route::post('orders', [Controllers\OrderController::class, 'store'])->name('orders.store');
Route::post('orders/notification', [Controllers\OrderController::class, 'notification'])->name('orders.notification');
Route::put('orders/{order}/cancel', [Controllers\OrderController::class, 'cancel'])->name('orders.cancel');