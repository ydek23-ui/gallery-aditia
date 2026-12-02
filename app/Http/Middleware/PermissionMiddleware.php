<?php

namespace App\Http\Middleware;

use App\Models\User as AuthUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware is intentionally left empty for now so the
     * admin-gated feature set can be extended later without coupling
     * every action to a specific guard.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }
}
