<?php

use App\Http\Controllers\WholesaleOrderController;
use App\Http\Controllers\WholesaleProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('wholesale')->group(function () {
    Route::get('/products', [WholesaleProductController::class, 'index']);
    Route::get('/orders', [WholesaleOrderController::class, 'index']);
    Route::get('/orders/{wholesaleOrder}', [WholesaleOrderController::class, 'show']);
});
