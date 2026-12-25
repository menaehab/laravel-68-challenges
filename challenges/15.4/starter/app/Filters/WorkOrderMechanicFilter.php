<?php

namespace App\Filters;

use Closure;

class WorkOrderMechanicFilter
{
    public function handle(WorkOrderSearchPayload $payload, Closure $next): WorkOrderSearchPayload
    {
        // TODO: Filter by mechanic_id when present.
        return $next($payload);
    }
}
