<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SignupController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // TODO: Validate name, email, password (confirmed), and optional Egyptian phone.
        // TODO: Create the User and return 201 JSON with id, name, email, phone.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
