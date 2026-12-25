<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonRequest;
use App\Models\Tutor;
use Illuminate\Http\JsonResponse;

class LessonController extends Controller
{
    public function store(StoreLessonRequest $request, Tutor $tutor): JsonResponse
    {
        // TODO: Create Lesson via $tutor->lessons()->create($request->validated()) and return 201 JSON.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
