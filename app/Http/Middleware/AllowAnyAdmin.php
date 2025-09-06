<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AllowAnyAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $superRole = config('constants.roles.superadmin');
        $adminRole = config('constants.roles.admin');
        $managerRole = config('constants.roles.manager');
        $editorRole = config('constants.roles.editor');
        
        $getRouteName = $request->route()->getName();
        $users = User::count();
        
        if(Auth::check() && Auth::user()->hasAnyRole([$superRole, $adminRole, $managerRole, $editorRole])) {
            return $next($request);
        }

        if($getRouteName == 'filament.admin.auth.register' && $users == 1) {
            return $next($request);
        }

        return redirect()->route('unauthorize');
    }
}
