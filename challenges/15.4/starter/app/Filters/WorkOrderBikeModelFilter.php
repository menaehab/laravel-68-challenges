<?php

namespace App\Filters;

use Closure;

class WorkOrderBikeModelFilter
{
    public function handle(WorkOrderSearchPayload $payload, Closure $next): WorkOrderSearchPayload
    {
        // TODO: Filter by bike_model substring when present.
        return $next($payload);
    }
}
