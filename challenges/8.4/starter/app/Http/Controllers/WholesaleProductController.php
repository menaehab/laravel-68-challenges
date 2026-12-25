<?php

namespace App\Http\Controllers;

use App\Http\Resources\WholesaleProductResource;
use App\Models\WholesaleProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WholesaleProductController extends Controller
{
    public function index(): AnonymousResourceCollection|JsonResponse
    {
        // TODO: Return WholesaleProductResource::collection(WholesaleProduct::all()).
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
