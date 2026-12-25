<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    /**
     * TODO: Return paginated, sortable shows with episodes_count,
     * downloads_count, and latest_episode_at within the query budget (<= 3 queries).
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
