<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffHasRole
{
    /**
     * Usage in routes: ->middleware('role:admin')
     * or for multiple allowed roles: ->middleware('role:admin,manager')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $staff = Auth::guard('staff')->user();

        abort_if(! $staff || ! $staff->role || ! in_array($staff->role->name, $roles, true), 403);

        return $next($request);
    }
}
