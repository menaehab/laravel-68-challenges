<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// TODO: Protect this admin route group with ['auth:sanctum', 'role:admin'].
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::get('/audit-logs', [AdminController::class, 'auditLogs']);
});
