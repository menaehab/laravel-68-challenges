<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\JsonResponse;

class RoomAvailabilityController extends Controller
{
    /**
     * TODO: Return room availability with 5m fresh cache, 1h stale fallback (degraded=true),
     * and immediate reflection of accepted booking webhooks.
     */
    public function show(Room $room): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
