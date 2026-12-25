<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::delete('/auth/tokens/{tokenId}', [AuthController::class, 'revokeToken']);

    Route::get('/recipes', [RecipeController::class, 'index']);
    Route::post('/recipes', [RecipeController::class, 'store']);
    Route::patch('/recipes/{recipe}', [RecipeController::class, 'update']);

    // TODO: Protect moderation routes with the 'role:moderator' middleware.
    Route::prefix('moderation')->group(function () {
        Route::post('/recipes/{recipe}/hide', [ModerationController::class, 'hide']);
        Route::post('/recipes/{recipe}/unhide', [ModerationController::class, 'unhide']);
    });
});
