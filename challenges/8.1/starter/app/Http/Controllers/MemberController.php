<?php

namespace App\Http\Controllers;

use App\Http\Resources\MemberResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MemberController extends Controller
{
    public function index(): AnonymousResourceCollection|JsonResponse
    {
        // TODO: Return MemberResource::collection(User::all()).
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function show(User $user): MemberResource|JsonResponse
    {
        // TODO: Return new MemberResource($user).
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
