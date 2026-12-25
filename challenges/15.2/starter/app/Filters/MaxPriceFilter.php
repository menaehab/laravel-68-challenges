<?php

namespace App\Filters;

use Closure;

class MaxPriceFilter
{
    public function handle(PropertySearchPayload $payload, Closure $next): PropertySearchPayload
    {
        // TODO: Filter by price <= max_price when present and non-empty.
        return $next($payload);
    }
}
