<?php
namespace App\Providers\Filament;

use Filament\Panel;
use Filament\Pages;
use Filament\Widgets;
use App\Enums\Platform;
use App\Filament\Pages\EditProfile;
use App\Filament\Auth\Login;
use App\Filament\Widgets\AppInfoWidget;
use App\Filament\Widgets\BlogPostChart;
use App\Filament\Widgets\ContactMailChart;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\UserChart;
use App\Http\Middleware\RedirectToProperPanelMiddleware;
use Filament\Support\Colors\Color;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Support\Facades\Auth;

class Common
{
    public static function applyCommon(Panel $panel, Platform $platform): Panel
    {
        $me = Auth::user();

        return $panel
            ->id($platform->value)
            ->path($platform->value)
            ->login(Login::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->sidebarCollapsibleOnDesktop()
            // ->topNavigation()
            ->navigationGroups([
                NavigationGroup::make(FILAMENT_NAV['settings_app']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['broadcasts']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['user']['group'])
                    // ->icon(FILAMENT_NAV['user']['icon'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['contact_form']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['newsletter_subscribers']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['page']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['posts']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['comments']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['gallery_images']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['timelines']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(FILAMENT_NAV['image_scroller']['group'])
                    ->collapsed()
                    ->collapsible(true),
                NavigationGroup::make(config('constants.filament_custom_nav_label'))
                    ->collapsed()
                    ->collapsible(true),
            ])
            ->userMenuItems([
                'profile' => MenuItem::make()
                ->label('View Profile')
                ->url(fn (): string => route('profile', [Auth::user()->username])),
                MenuItem::make()
                    ->label('Change Password')
                    // ->url(fn (): string => EditProfile::getUrl())
                    ->url(fn (): string => route("filament.$platform->value.resources.users-accounts.index", ['tableSearch=' . Auth::user()->username]))
                    ->icon('heroicon-o-key'),
            ])
            ->navigationItems([
                NavigationItem::make('Creating App')
                    ->url('https://creat.i.ng', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-book-open')
                    ->group(config('constants.filament_custom_nav_label')),
            ])
            ->sidebarWidth('16rem')
            ->maxContentWidth('full')
            // ->profile(EditProfile::class)
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path("Filament/Widgets"), for: "App\\Filament\\Widgets")         
            ->widgets([
                Widgets\AccountWidget::class,
                // AppInfoWidget::class,
                // UserChart::class,
                // BlogPostChart::class,
                // StatsOverview::class,
                // ContactMailChart::class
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
                RedirectToProperPanelMiddleware::class, 
            ])
            ->authGuard('web')
            ->unsavedChangesAlerts()
            ->viteTheme('resources/css/filament/core/theme.css')
            ->renderHook(
                'panels::body.start',
                fn () => view('components.includes.panel-header'),
            )
            ->renderHook(
                'panels::body.end',
                fn () => view('components.includes.panel-footer'),
            );
    }
}