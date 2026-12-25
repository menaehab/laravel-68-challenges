<?php

use App\Http\Controllers\MealKitReadinessController;
use Illuminate\Support\Facades\Route;

Route::get('/live', [MealKitReadinessController::class, 'live']);
Route::get('/ready', [MealKitReadinessController::class, 'ready']);
