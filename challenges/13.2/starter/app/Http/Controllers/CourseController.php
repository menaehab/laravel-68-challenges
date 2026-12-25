<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * TODO: Return a paginated, sortable list of courses with SQL-computed
     * students_count and latest_enrolment_at without loading enrolments.
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Not implemented',
        ], 501);
    }
}
