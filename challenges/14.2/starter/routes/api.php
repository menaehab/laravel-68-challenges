<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::post('/events/{event}/bookings', [BookingController::class, 'store']);
