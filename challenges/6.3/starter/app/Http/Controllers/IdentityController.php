<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerifyIdentityRequest;
use Illuminate\Http\JsonResponse;

class IdentityController extends Controller
{
    public function store(VerifyIdentityRequest $request): JsonResponse
    {
        // TODO: Return 200 JSON with status 'verified' and validated national_id.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
