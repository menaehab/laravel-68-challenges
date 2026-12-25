<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        // TODO: Validate email, password, optional device_name and abilities.
        // Verify credentials (return 401 on mismatch), issue a Sanctum token
        // with the requested abilities, and return 200 with { token, abilities }.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function logout(Request $request): JsonResponse
    {
        // TODO: Revoke ONLY the current access token and return 200 { message: 'Logged out.' }.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function me(Request $request): JsonResponse
    {
        // TODO: Return the authenticated user's id, name, and email.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
