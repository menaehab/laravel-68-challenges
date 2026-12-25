<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // TODO: Require 'recipes:read' token ability and return visible recipes in { data: [...] }.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function store(Request $request): JsonResponse
    {
        // TODO: Require 'recipes:write' token ability, validate and create recipe, return 201.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function update(Request $request, Recipe $recipe): JsonResponse
    {
        // TODO: Require BOTH 'recipes:write' token ability AND RecipePolicy::update authorization.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
