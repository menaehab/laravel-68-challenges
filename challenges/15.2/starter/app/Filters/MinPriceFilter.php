<?php

namespace App\Filters;

use Closure;

class MinPriceFilter
{
    public function handle(PropertySearchPayload $payload, Closure $next): PropertySearchPayload
    {
        // TODO: Filter by price >= min_price when present and non-empty.
        return $next($payload);
    }
}
