<?php

namespace App\Http\Controllers;

use App\Services\PaymentGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentGateway $gateway,
    ) {}

    /**
     * TODO: Enforce Idempotency-Key handling, payload hash checking,
     * failure retries, and duplicate protection.
     */
    public function store(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
