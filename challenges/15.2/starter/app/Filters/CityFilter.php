<?php

namespace App\Filters;

use Closure;

class CityFilter
{
    public function handle(PropertySearchPayload $payload, Closure $next): PropertySearchPayload
    {
        // TODO: Filter by city when present and non-empty.
        return $next($payload);
    }
}
