<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect(route('admin.login'));
        }

        return $next($request);
    }

    /**
     * Log the current user in for the admin guard without exposing
     * public login form behaviour. Used only by local setup helpers.
     */
    public function loginUsingUser(User $user): void
    {
        Auth::setUser($user);
    }
}
