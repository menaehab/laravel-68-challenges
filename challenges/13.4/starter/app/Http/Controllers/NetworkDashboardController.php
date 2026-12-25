<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class NetworkDashboardController extends Controller
{
    /**
     * TODO: Return network totals and top 5 shows within the query budget (<= 4 queries).
     */
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
