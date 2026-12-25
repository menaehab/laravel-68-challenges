<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OverdueLoansReportController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // TODO: Validate optional days (integer, min:0) and return overdue unreturned loans.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
