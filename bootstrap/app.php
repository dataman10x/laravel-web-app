<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->preventRequestsDuringMaintenance(except: [
            '/api/maintenance-activate',
            '/api/maintenance-deactivate',
            '/admin*',
            '/superadmin*',
            'app.filament.auth.login',
            'livewire*'
        ]);
        // $middleware->validateCsrfTokens(except: [
        //     'livewire*'
        // ]);
    })
    ->registered(function($app) {
        $app->usePublicPath(path: realpath(base_path('public_html')));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
