<?php

use App\Http\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/work-orders', [WorkOrderController::class, 'index']);
Route::post('/work-orders/{workOrder}/transition', [WorkOrderController::class, 'transition']);
