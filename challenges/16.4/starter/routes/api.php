<?php

use App\Http\Controllers\ChannelWebhookController;
use App\Http\Controllers\RoomAvailabilityController;
use Illuminate\Support\Facades\Route;

Route::get('/rooms/{room}/availability', [RoomAvailabilityController::class, 'show']);
Route::post('/webhooks/channel/bookings', [ChannelWebhookController::class, 'store']);
