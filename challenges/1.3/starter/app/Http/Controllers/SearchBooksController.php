<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchBooksController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // TODO: Validate q (required, string, min:2) and max_price (nullable, numeric, min:0),
        // then return matching books as JSON.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
