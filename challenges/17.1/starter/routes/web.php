<?php

use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/live', [HealthController::class, 'live']);
Route::get('/ready', [HealthController::class, 'ready']);
