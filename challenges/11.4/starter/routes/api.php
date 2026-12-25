<?php

use App\Http\Controllers\BakeryCheckoutController;
use Illuminate\Support\Facades\Route;

Route::post('/bakery/checkout', [BakeryCheckoutController::class, 'store']);
