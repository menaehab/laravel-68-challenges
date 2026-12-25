<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // TODO: Filter unsold cars, apply whitelisted sort + direction, paginate with per_page cap of 50
        // and preserve query string on pagination links.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
