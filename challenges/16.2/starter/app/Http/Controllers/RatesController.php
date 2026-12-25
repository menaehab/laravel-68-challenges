<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class RatesController extends Controller
{
    /**
     * TODO: Fetch currency rates with 5-minute fresh cache, 1-hour stale fallback
     * (degraded=true), 503 when expired/missing, and Cache::lock('rates:refresh') stampede protection.
     */
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
