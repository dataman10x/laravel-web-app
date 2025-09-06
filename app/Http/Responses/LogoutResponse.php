<?php
namespace App\Http\Responses;

use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Filament\Http\Responses\Auth\LogoutResponse as BaseLogoutResponse;
use Illuminate\Support\Facades\Auth;

class LogoutResponse extends BaseLogoutResponse
{
    public function toResponse($request): RedirectResponse
    {
        $roles = config('constants.roles');
        // $user = Auth::user();

        if(Filament::getCurrentPanel()->getId() == $roles['superadmin']
         || Filament::getCurrentPanel()->getId() == $roles['admin']) {
            return redirect()->to('profile');
         }
 
        return parent::toResponse($request);
    }
}