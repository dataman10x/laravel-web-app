<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AllowAdminOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $adminRole = config('constants.roles.superadmin');
        $userRole = config('constants.roles.admin');
        if(Auth::check() && Auth::user()->hasAnyRole([$adminRole, $userRole])) {
            return $next($request);
        }
        return redirect()->route('unauthorize');
    }
}
