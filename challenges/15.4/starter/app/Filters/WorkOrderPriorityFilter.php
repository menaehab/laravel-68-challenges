<?php

namespace App\Filters;

use Closure;

class WorkOrderPriorityFilter
{
    public function handle(WorkOrderSearchPayload $payload, Closure $next): WorkOrderSearchPayload
    {
        // TODO: Filter by priority when present.
        return $next($payload);
    }
}
