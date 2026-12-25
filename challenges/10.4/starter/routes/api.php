<?php

use App\Http\Controllers\TimetableController;
use Illuminate\Support\Facades\Route;

// TODO: Apply throttle:timetable middleware to the station timetable endpoint.
Route::get('/stations/{stationCode}/timetable', [TimetableController::class, 'show']);
