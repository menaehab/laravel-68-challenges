<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    /**
     * TODO: Implement transactional, locked, idempotent top-up.
     */
    public function topup(Request $request, int $wallet): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    /**
     * TODO: Implement transactional, locked, idempotent stall payment.
     */
    public function pay(Request $request, int $wallet): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    /**
     * TODO: Implement transactional, locked single-use refund for a payment movement.
     */
    public function refund(Request $request, int $wallet): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    /**
     * TODO: Implement deadlock-free transfer by locking wallets in ascending ID order.
     */
    public function transfer(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
