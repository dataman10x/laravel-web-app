<?php

use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Middleware\PreventRequestsDuringMaintenance;
use App\Livewire\Admin\AdminActivationForm;
use App\Livewire\Admin\SuperadminActivationForm;
use App\Livewire\Pages\DynamicPages;
use App\Livewire\Pages\InactiveAdminPage;
use App\Models\Page;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::middleware([PreventRequestsDuringMaintenance::class, 'guest'])->group(function () {
    // public paths for only guests (users not logged in)

    $users = 0;
    
    if (Schema::hasTable('users')) {
        $users = User::count();
    }

    if($users > 0) {
        Route::redirect('/login', '/user/login')->name('app.login');
    }
    else {
        Route::redirect('/login', '/home')->name('login.home');
        Route::get('/app/login', function () {
            return view('components.not-found-page', 
            [
                'heading' => 'Restricted!',
                'body' => 'Login will only be active after at least an account has been created. You may sign up for an account.'
            ]);
        })->name('app.login');
    }

    if($users > 1) {
        Route::redirect('/register', '/user/register')->name('app.register');
    }
    else {
        Route::redirect('/register', '/home')->name('app.register.home');
        Route::get('/app/register', function () {
            return view('components.not-found-page', 
            [
                'heading' => 'Restricted!',
                'body' => 'Registration will only be active after the Admin account has been created. Contact the App vendor for the admin specific url'
            ]);
        })->name('app.register');
    }

    Route::group(['prefix' => '/xxx'], function() use($users)
    {
        if($users == 0) {
            Route::get('/superadmin', SuperadminActivationForm::class)
            ->name('superadmin.register');
        }
        else{
            Route::get('/superadmin', InactiveAdminPage::class)
            ->name('superadmin.register');
        }
    });

    Route::group(['prefix' => '/new'], function() use($users)
    {
        if($users == 1) {
            Route::get('/admin', AdminActivationForm::class)
            ->name('admin.register');
        } else{
            Route::get('/admin', InactiveAdminPage::class)
            ->name('admin.register');
        }
    });

    // Route::get('/admin/register', Register::class)
    // ->name('admin.register');

    Route::get('auth/{provider}/redirect', [SocialiteController::class, 'loginSocial'])
        ->name('socialite.auth');
 
    Route::get('auth/{provider}/callback', [SocialiteController::class, 'callbackSocial'])
        ->name('socialite.callback');
});
