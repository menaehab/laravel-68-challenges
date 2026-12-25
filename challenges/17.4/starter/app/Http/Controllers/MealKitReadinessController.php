<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class MealKitReadinessController extends Controller
{
    /**
     * TODO: Return 200 {"status":"ok"} with zero I/O.
     */
    public function live(): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    /**
     * TODO: Check database, cache, and overdue meal subscription backlog.
     */
    public function ready(): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
