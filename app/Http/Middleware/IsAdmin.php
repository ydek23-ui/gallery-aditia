<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User as AuthUser;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Ensure the current user is an admin.
     *
     * Keep this lightweight so route protection works even when
     * the admin route group is applied on a public-facing project.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user instanceof AuthUser || ! $user->isAdmin()) {
            abort(403, 'Akses ini hanya tersedia untuk admin.');
        }

        return $next($request);
    }
}
