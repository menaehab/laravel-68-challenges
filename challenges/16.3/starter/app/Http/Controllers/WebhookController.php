<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    /**
     * TODO: Verify X-Timestamp freshness and X-Signature HMAC using hash_equals(),
     * deduplicate by event_id (200 on repeat), and dispatch ProcessWebhookEvent (202 on new).
     */
    public function handle(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
