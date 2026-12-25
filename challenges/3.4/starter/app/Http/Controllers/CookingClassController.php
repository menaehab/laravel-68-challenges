<?php

namespace App\Http\Controllers;

use App\Models\CookingClass;
use Illuminate\Http\JsonResponse;

class CookingClassController extends Controller
{
    public function index(): JsonResponse
    {
        // TODO: Return cooking classes with students_count.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
