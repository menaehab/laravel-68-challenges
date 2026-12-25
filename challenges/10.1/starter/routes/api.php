<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function (Request $request) {
    return response()->json([
        'ok' => true,
        'correlation_id' => $request->attributes->get('correlation_id'),
    ]);
});

Route::get('/boom', function () {
    throw new RuntimeException('Simulated failure');
});
