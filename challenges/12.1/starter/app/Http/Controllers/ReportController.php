<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // TODO: Validate 'type', create Report with status 'queued',
        // dispatch GenerateReportJob, and return 202 with { id, status: 'queued' }.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function show(Report $report): JsonResponse
    {
        // TODO: Return 200 JSON with report id, type, status, result, error.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
