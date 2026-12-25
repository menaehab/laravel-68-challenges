<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // TODO: Filter JobListing using when() for city, type, and min_salary.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
