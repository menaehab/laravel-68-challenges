<?php

use Illuminate\Support\Facades\Route;

// TODO: Apply the 'throttle:exports' middleware to POST /api/exports only.
Route::post('/exports', function () {
    return response()->json(['status' => 'queued']);
});

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});
