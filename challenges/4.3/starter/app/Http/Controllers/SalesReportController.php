<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // TODO: Validate from/to (to >= from), query aggregated count/total/average/largest per branch in ONE query.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
