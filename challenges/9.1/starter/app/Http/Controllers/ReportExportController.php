<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportExportController extends Controller
{
    public function export(Request $request): JsonResponse
    {
        // TODO: Check that the current Sanctum token has the 'reports:export' ability.
        // Return 403 if missing, otherwise return 200 with { status: 'exported' }.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
