<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorrelationIdMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // TODO: Reuse incoming X-Correlation-Id or generate a UUID,
        // store in $request->attributes->set('correlation_id', $id),
        // measure duration, attach X-Correlation-Id header to the response,
        // and write one Log::info('http.request', [...]) entry.
        return $next($request);
    }
}
