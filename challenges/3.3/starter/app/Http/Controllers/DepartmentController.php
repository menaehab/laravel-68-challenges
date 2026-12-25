<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    public function show(Department $department): JsonResponse
    {
        // TODO: Load employees_count and parkingSpots without N+1 queries, then return JSON.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
