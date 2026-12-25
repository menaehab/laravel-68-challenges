<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/error-demo/auth', function () {
    return response()->json(['ok' => true]);
});

Route::get('/error-demo/forbidden', function () {
    abort(403, 'You do not have permission.');
});

Route::get('/error-demo/not-found', function () {
    abort(404, 'Resource not found.');
});

Route::post('/error-demo/validate', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    return response()->json(['ok' => true]);
});

Route::get('/error-demo/crash', function () {
    throw new RuntimeException('SQLSTATE[42S02]: Base table not found: SELECT * FROM secret_credentials');
});
