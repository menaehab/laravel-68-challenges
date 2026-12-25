<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        // TODO: Authenticate user, create token with requested abilities (default ['recipes:read']),
        // and return { token_id, token, abilities }.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function revokeToken(Request $request, int $tokenId): JsonResponse
    {
        // TODO: Delete ONLY the token with $tokenId owned by $request->user().
        // Return 404 if not found, 200 { revoked: true } if deleted.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
