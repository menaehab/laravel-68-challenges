<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // TODO: Inject App\Contracts\PaymentGateway via constructor injection.

    public function store(Request $request): JsonResponse
    {
        // TODO: Validate amount_cents and currency, charge via the injected PaymentGateway,
        // and return 200 JSON with the charge result.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
