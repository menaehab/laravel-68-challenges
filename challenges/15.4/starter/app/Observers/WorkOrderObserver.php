<?php

namespace App\Observers;

use App\Models\WorkOrder;

class WorkOrderObserver
{
    public function created(WorkOrder $workOrder): void
    {
        // TODO: Update mechanic.open_orders_count when an open work order is created.
    }

    public function updated(WorkOrder $workOrder): void
    {
        // TODO: Update mechanic.open_orders_count on status changes or mechanic reassignment.
    }

    public function deleted(WorkOrder $workOrder): void
    {
        // TODO: Update mechanic.open_orders_count when an open work order is deleted.
    }
}
