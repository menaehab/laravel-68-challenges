<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    /**
     * TODO: Run WorkOrder::query() through Pipeline using config('work_order_filters').
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    /**
     * TODO: Transition the work order and return 200 on success or 422 on invalid transition.
     */
    public function transition(Request $request, WorkOrder $workOrder): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }
}
