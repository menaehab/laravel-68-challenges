<?php

namespace App\Http\Controllers;

use App\Http\Resources\WholesaleOrderResource;
use App\Models\WholesaleOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WholesaleOrderController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection|JsonResponse
    {
        // TODO: Eager-load 'product' (and 'customer' when $request->query('include') === 'customer'), return WholesaleOrderResource::collection(...).
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function show(Request $request, WholesaleOrder $wholesaleOrder): WholesaleOrderResource|JsonResponse
    {
        // TODO: Load 'product' (and 'customer' if requested) and return new WholesaleOrderResource($wholesaleOrder).
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
