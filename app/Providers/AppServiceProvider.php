<?php

namespace App\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    public $singletons = [
        \Filament\Http\Responses\Auth\Contracts\LoginResponse::class => \App\Http\Responses\LoginResponse::class,
        \Filament\Http\Responses\Auth\Contracts\LogoutResponse::class => \App\Http\Responses\LogoutResponse::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SendEmailVerificationNotification::class, SendEmailVerificationNotification::class);

        if (env('APP_ENV') !== 'local') {
            URL::forceScheme('https');
            // $this->app->bind('path.public', function() {
            //     return base_path('../public_html');
            // });
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        parent::boot();
        
        try {
            $key = config('constants.settings_token_keys.override_maintenance');
            $dbSecret = \App\Models\SettingsTokens::find($key);
            $newValue = $dbSecret->data;
            $delim = '"';
            if(!is_null($newValue)) {
                $path = base_path('.env');
                // get old value from current env
                $oldValue = env($key);

                // was there any change?
                if ($oldValue !== $newValue && file_exists($path)) {
                    // replace current value with new value 
                    file_put_contents(
                        $path, str_replace(
                            $key.'='.$delim.$oldValue.$delim, 
                            $key.'='.$delim.$newValue.$delim, 
                            file_get_contents($path)
                        )
                    );
                }
            }
        } catch (\Throwable $th) {
            // throw $th;
        }

        // Implicitly grant "Super Admin" role all permissions
        Gate::before(function ($user, $ability) {
            $roles = [
                config('constants.roles.superadmin')
            ];
            return $user->hasAnyRole($roles) ? true : null;
        });

        // Event::listen(
        //     Registered::class,
        //     [SendEmailVerificationNotification::class, 'handle']
        // );

        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
            fn (): View => view('components.includes.login-header'),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
            fn (): View => view('components.includes.login-footer'),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE,
            fn (): View => view('components.includes.login-header'),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_REGISTER_FORM_AFTER,
            fn (): View => view('components.includes.login-footer'),
        );
        
    }
}
