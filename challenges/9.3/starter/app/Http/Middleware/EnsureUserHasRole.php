<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // TODO: Reject unauthenticated users with 401, reject users whose role
        // is not in $roles with 403, otherwise pass to $next($request).
        return $next($request);
    }
}
