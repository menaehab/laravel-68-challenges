<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function total(Request $request): JsonResponse
    {
        // TODO: Validate items[{template_id, quantity}], compute exact total with Money, return total_piasters & total_decimal.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
