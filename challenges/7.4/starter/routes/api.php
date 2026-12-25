<?php

use App\Http\Controllers\AdminDesignerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/storefront/templates', [StorefrontController::class, 'index']);
Route::post('/cart/total', [CartController::class, 'total']);

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/designers/trashed', [AdminDesignerController::class, 'trashed']);
    Route::delete('/designers/{designer}', [AdminDesignerController::class, 'destroy']);
    Route::post('/designers/{id}/restore', [AdminDesignerController::class, 'restore']);
    Route::delete('/designers/{id}/force', [AdminDesignerController::class, 'forceDestroy']);
});
