<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * TODO: Lock the event row with lockForUpdate() inside a transaction,
     * verify stock >= quantity, decrement stock, and create the booking.
     */
    public function store(Request $request, int $event): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
