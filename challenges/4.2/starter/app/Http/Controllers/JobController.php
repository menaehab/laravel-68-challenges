<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // TODO: Validate sort (salary, created_at, title) and direction (asc, desc),
        // then return sorted JobListing records with id tie-breaker.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
