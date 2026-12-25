<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function show(Member $member, Loan $loan): JsonResponse
    {
        // TODO: Return the scoped loan.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function store(Request $request, Member $member): JsonResponse
    {
        // TODO: Validate (book_title, due_at), create loan for member, return 201.
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function returnLoan(Member $member, Loan $loan): JsonResponse
    {
        // TODO: If already returned, return 422. Otherwise set returned_at = now() and return 200.
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
