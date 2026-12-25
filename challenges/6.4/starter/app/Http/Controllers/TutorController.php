<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveTutorRequest;
use App\Models\Tutor;
use Illuminate\Http\JsonResponse;

class TutorController extends Controller
{
    public function store(SaveTutorRequest $request): JsonResponse
    {
        // TODO: Create Tutor from $request->validated() and return 201 JSON.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function update(SaveTutorRequest $request, Tutor $tutor): JsonResponse
    {
        // TODO: Update Tutor from $request->validated() and return 200 JSON.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
