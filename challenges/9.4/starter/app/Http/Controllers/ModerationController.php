<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\JsonResponse;

class ModerationController extends Controller
{
    public function hide(Recipe $recipe): JsonResponse
    {
        // TODO: Set $recipe->is_hidden = true, save, and return 200 JSON.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function unhide(Recipe $recipe): JsonResponse
    {
        // TODO: Set $recipe->is_hidden = false, save, and return 200 JSON.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
