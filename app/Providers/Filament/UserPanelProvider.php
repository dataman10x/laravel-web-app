<?php

namespace App\Providers\Filament;

use App\Enums\Platform;
use App\Filament\Auth\Login;
use App\Filament\Auth\Register;
use App\Livewire\Admin\AdminActivationForm;
use App\Livewire\Admin\SuperadminActivationForm;
use App\Livewire\Pages\InactiveAdminPage;
use App\Livewire\Partials\DisabledLoginForm;
use App\Livewire\Partials\DisabledRegisterForm;
use App\Models\SettingsApp;
use App\Models\User;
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

class UserPanelProvider extends PanelProvider
{

    public function panel(Panel $panel): Panel
    {
        $brandName = 'User CPanel';
        $registerComponent = $this->checkIfActive('register')? Register::class: DisabledRegisterForm::class;
        $loginComponent = $this->checkIfActive()? Login::class: DisabledLoginForm::class;
        
        $panel = Common::applyCommon($panel, Platform::User);
        $modelUser = 'User';
        $modelSettingsUser = 'SettingsUser';
        $modelProfiles = 'Profiles';
        $modelDirectMessages = 'DirectMessages';
        $modelDirectReplies = 'DirectReplies';
        $modelTeamMembers = 'TeamMembers';

        return $panel
            ->default()
            ->brandName($brandName)
            ->emailVerification()
            ->login($loginComponent)
            ->passwordReset()
            ->registration($registerComponent)

            // RESOURCES SECTION
            ->discoverResources(in: app_path("Filament/Models/$modelUser/Resources"), for: "App\\Filament\\Models\\$modelUser\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelUser/Pages"), for: "App\\Filament\\Models\\$modelUser\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelSettingsUser/Resources"), for: "App\\Filament\\Models\\$modelSettingsUser\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelSettingsUser/Pages"), for: "App\\Filament\\Models\\$modelSettingsUser\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelProfiles/Resources"), for: "App\\Filament\\Models\\$modelProfiles\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelProfiles/Pages"), for: "App\\Filament\\Models\\$modelProfiles\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelDirectMessages/Resources"), for: "App\\Filament\\Models\\$modelDirectMessages\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelDirectMessages/Pages"), for: "App\\Filament\\Models\\$modelDirectMessages\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelDirectReplies/Resources"), for: "App\\Filament\\Models\\$modelDirectReplies\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelDirectReplies/Pages"), for: "App\\Filament\\Models\\$modelDirectReplies\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelTeamMembers/Resources"), for: "App\\Filament\\Models\\$modelTeamMembers\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelTeamMembers/Pages"), for: "App\\Filament\\Models\\$modelTeamMembers\\Pages")

            // WIDGETS SECTION
            
            ->discoverWidgets(in: app_path("Filament/Models/$modelSettingsUser/Widgets"), for: "App\\Filament\\Models\\$modelSettingsUser\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelProfiles/Widgets"), for: "App\\Filament\\Models\\$modelProfiles\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelDirectMessages/Widgets"), for: "App\\Filament\\Models\\$modelDirectMessages\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelDirectReplies/Widgets"), for: "App\\Filament\\Models\\$modelDirectReplies\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelTeamMembers/Widgets"), for: "App\\Filament\\Models\\$modelTeamMembers\\Widgets")

            ->widgets([
                // 
            ]);
    }

    protected function checkIfActive($type = 'login'): bool
    {
        $res = true;
        $booleanEnums = config('constants.boolean_enum_type_1');
        $appKeys = config('constants.settings_app_keys');

        try {
            if($type == 'login') {
                $dbLoginAuth = SettingsApp::find($appKeys['users_can_login']);
                if($dbLoginAuth->status !== $booleanEnums[0]) {
                    $res = false;
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        try {
            if($type == 'register') {
                $dbLoginAuth = SettingsApp::find($appKeys['users_can_register']);
                if($dbLoginAuth->status !== $booleanEnums[0]) {
                    $res = false;
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $res;
    }
}
