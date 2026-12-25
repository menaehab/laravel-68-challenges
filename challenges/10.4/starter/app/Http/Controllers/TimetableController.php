<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TimetableController extends Controller
{
    public function show(Request $request, string $stationCode): Response
    {
        // TODO:
        // 1. Compute ETag for $stationCode using ONE aggregate query on trips.
        // 2. If If-None-Match matches, return 304 Not Modified with ETag and empty body (no trips loaded).
        // 3. Otherwise load trips for $stationCode and return 200 JSON { station, trips } with ETag.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
