<?php

use App\Http\Controllers\IdentityController;
use Illuminate\Support\Facades\Route;

Route::post('/verify-identity', [IdentityController::class, 'store']);
