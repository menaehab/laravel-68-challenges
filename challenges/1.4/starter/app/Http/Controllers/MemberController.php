<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\JsonResponse;

class MemberController extends Controller
{
    public function show(Member $member): JsonResponse
    {
        // TODO: Load loans and return the member.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
