<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    /**
     * TODO: Return 200 {"status":"ok"} with zero I/O (no DB, cache, or HTTP).
     */
    public function live(): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    /**
     * TODO: Check database, cache, queue, migrations (critical) and downstream (non-critical),
     * returning 200 ok, 200 degraded, or 503 unhealthy without leaking any secrets.
     */
    public function ready(): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
