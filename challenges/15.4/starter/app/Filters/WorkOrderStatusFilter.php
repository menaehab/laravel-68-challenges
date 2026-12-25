<?php

namespace App\Filters;

use Closure;

class WorkOrderStatusFilter
{
    public function handle(WorkOrderSearchPayload $payload, Closure $next): WorkOrderSearchPayload
    {
        // TODO: Filter by status when present.
        return $next($payload);
    }
}
