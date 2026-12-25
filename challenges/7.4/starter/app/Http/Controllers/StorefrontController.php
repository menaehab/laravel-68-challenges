<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\JsonResponse;

class StorefrontController extends Controller
{
    public function index(): JsonResponse
    {
        // TODO: Return visible templates wrapped in ['data' => ...].
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
