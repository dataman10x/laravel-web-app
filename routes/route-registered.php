<?php

use App\Http\Middleware\PreventRequestsDuringMaintenance;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::middleware(['auth', 'verified', PreventRequestsDuringMaintenance::class])->group(function () {
    
    // Route::redirect('/logout', '/user/login')->name('logout');

    Route::post('/logout', function () {
        Filament::auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect(route('home'));
    })->name('logout');
 });
