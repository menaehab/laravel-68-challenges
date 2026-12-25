<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function store(SaveProductRequest $request): JsonResponse
    {
        // TODO: Persist $request->validated() only, assigning owner_id from $request->user()->id.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function update(SaveProductRequest $request, Product $product): JsonResponse
    {
        // TODO: Update $product with $request->validated() only and return 200 JSON.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
