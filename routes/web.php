<?php

use App\View\Components\FallbackPage;
use App\View\Components\InactiveServicePage;
use App\View\Components\UnauthorizePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Log;

Route::get('/{inactivated}/{a?}/{b?}/{c?}/{d?}', 
    [InactiveServicePage::class, 'init'])
    ->whereIn('inactivated', INACTIVE_PREMIUM_ROUTES);

require_once __DIR__.'/route-public.php';
require_once __DIR__.'/route-guest.php';
require_once __DIR__.'/route-admins.php';

require_once __DIR__.'/route-saac.php';


// Route::get('/email/verify', function () {
//     return view('auth.verify-email');
// })->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
})->name('filament.superadmin.auth.email-verification.verify');

require_once __DIR__.'/route-registered.php';

if(app()->environment() == 'local') {

}

// Route::controller(OrderController::class)->group(function () {
//     Route::get('/orders/{id}', 'show');
//     Route::post('/orders', 'store');
// });


Route::get('/unauthorize', [UnauthorizePage::class, 'render'])->name('unauthorize');

Route::fallback([FallbackPage::class, 'render']);