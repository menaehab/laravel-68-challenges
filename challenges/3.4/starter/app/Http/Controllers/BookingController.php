<?php

namespace App\Http\Controllers;

use App\Models\CookingClass;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BookingController extends Controller
{
    public function store(Request $request, CookingClass $cookingClass): JsonResponse
    {
        // TODO: Validate student_id, paid_amount, optional status; book student without duplicates.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function cancel(CookingClass $cookingClass, Student $student): Response|JsonResponse
    {
        // TODO: Detach student from cookingClass without deleting the Student; return 204.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
