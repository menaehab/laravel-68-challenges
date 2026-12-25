<?php

use App\Http\Controllers\PrintOrderController;
use Illuminate\Support\Facades\Route;

Route::post('/print-orders', [PrintOrderController::class, 'store']);
