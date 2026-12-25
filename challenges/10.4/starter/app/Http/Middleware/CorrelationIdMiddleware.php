<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorrelationIdMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // TODO: Reuse or generate X-Correlation-Id, store in request attributes,
        // attach to every response (including 304 and 429), and log once via Log::info.
        return $next($request);
    }
}
