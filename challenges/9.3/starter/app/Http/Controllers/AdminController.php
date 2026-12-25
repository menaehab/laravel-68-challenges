<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    public function dashboard(): JsonResponse
    {
        return response()->json(['section' => 'dashboard']);
    }

    public function users(): JsonResponse
    {
        return response()->json(['users' => User::query()->select(['id', 'name', 'email', 'role'])->get()]);
    }

    public function auditLogs(): JsonResponse
    {
        return response()->json(['logs' => []]);
    }
}
