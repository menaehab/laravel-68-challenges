<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderCollection;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): OrderCollection|JsonResponse
    {
        // TODO: Filter by optional status, compute total_value across the whole filtered set, paginate, and return OrderCollection with meta.total_value.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
