<?php

namespace App\Filters;

use Closure;

class BedroomsFilter
{
    public function handle(PropertySearchPayload $payload, Closure $next): PropertySearchPayload
    {
        // TODO: Filter by bedrooms >= requested value when present and non-empty.
        return $next($payload);
    }
}
