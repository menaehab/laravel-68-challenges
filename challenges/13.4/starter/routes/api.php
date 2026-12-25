<?php

use App\Http\Controllers\NetworkDashboardController;
use App\Http\Controllers\ShowController;
use Illuminate\Support\Facades\Route;

Route::get('/network/dashboard', [NetworkDashboardController::class, 'index']);
Route::get('/shows', [ShowController::class, 'index']);
