<?php

namespace App\Http\Controllers;

use App\Models\Designer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminDesignerController extends Controller
{
    public function trashed(Request $request): JsonResponse
    {
        // TODO: Ensure user is admin (403 otherwise) and return onlyTrashed designers in ['data' => ...].
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function destroy(Request $request, Designer $designer): JsonResponse
    {
        // TODO: Ensure user is admin, soft-delete designer, return 204.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function restore(Request $request, int $id): JsonResponse
    {
        // TODO: Ensure user is admin, restore trashed designer, return 200.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function forceDestroy(Request $request, int $id): JsonResponse
    {
        // TODO: Ensure user is admin, forceDelete designer (withTrashed), return 204.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
