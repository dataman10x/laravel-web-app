<?php
namespace App\Http\Responses;

use Filament\Pages\Dashboard;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;
use Filament\Http\Responses\Auth\LoginResponse as BaseLoginResponse;
use Illuminate\Support\Facades\Auth;

class LoginResponse extends BaseLoginResponse
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $roles = config('constants.roles');
        $user = Auth::user();
        if ($user->hasAnyRole([$roles['superadmin']])) {
            return redirect()->to(Dashboard::getUrl(panel: 'superadmin'));
        }

        if ($user->hasAnyRole([$roles['admin'], $roles['manager'], $roles['editor']])) {
            return redirect()->to(Dashboard::getUrl(panel: 'admin'));
        }
 
        return parent::toResponse($request);
    }
}