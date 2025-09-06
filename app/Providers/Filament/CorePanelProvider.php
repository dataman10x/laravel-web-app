<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class CorePanelProvider extends PanelProvider
{ // placeholder for core dir for resources
    public function panel(Panel $panel): Panel
    {
        // $baseName = '/Models';
        // $baseNameR = '\\Models';
        // $modelName = '/NewsletterSubscribers';
        // $modelNameR = '\\NewsletterSubscribers';

        $baseName = '/Models';
        $baseNameR = '\\Models';
        $modelName = '/Xxx';
        $modelNameR = '\\Xxx';
        $tagetPath = $baseName . $modelName;
        $tagetPathR = $baseNameR . $modelNameR;

        return $panel
            ->id('core')
            ->path('core')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path("Filament$tagetPath/Resources"), for: "App\\Filament$tagetPathR\\Resources")
            ->discoverPages(in: app_path("Filament$tagetPath/Pages"), for: "App\\Filament$tagetPathR\\Pages")
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path("Filament$tagetPath/Widgets"), for: "App\\Filament$tagetPathR\\Widgets")
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
