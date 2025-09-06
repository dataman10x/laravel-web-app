<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectToProperPanelMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $roles = config('constants.roles');
        $user = Auth::user();
        if (Filament::getCurrentPanel()->getId() !== $roles['superadmin'] && $user->hasAnyRole([$roles['superadmin']])) {
            return redirect()->to(Dashboard::getUrl(panel: 'superadmin'));
        }

        if (Filament::getCurrentPanel()->getId() !== $roles['admin'] && $user->hasAnyRole([$roles['admin'], $roles['manager'], $roles['editor']])) {
            return redirect()->to(Dashboard::getUrl(panel: 'admin'));
        }

        return $next($request);
    }
}
