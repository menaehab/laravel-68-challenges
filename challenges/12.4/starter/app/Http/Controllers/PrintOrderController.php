<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrintOrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // TODO: Validate album_name, copies, customer_email; create PrintOrder with
        // status 'received' and status_history ['received']; dispatch PrintOrderReceived;
        // return 202 with { id, status: 'received' }.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
