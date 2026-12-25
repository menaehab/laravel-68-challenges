<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // TODO: Validate product_id, quantity, customer_email; create Order;
        // dispatch OrderPlaced once; return 201 JSON.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
