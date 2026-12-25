<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DealerSalesReportController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // TODO: Return per-dealer sales figures (dealer_id, dealer_name, cars_sold, total_revenue, average_price)
        // in ONE grouped SQL query.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
