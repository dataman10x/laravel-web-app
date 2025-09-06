<?php

namespace App\Providers\Filament;

use App\Enums\Platform;
use App\Filament\Auth\Login;
use App\Filament\Auth\Register;
use App\Providers\Filament\Plugins\CoreSettingsPlugin;
use App\Http\Middleware\AllowSuperadminOnly;
use App\Livewire\Admin\AdminActivationForm;
use App\Livewire\Admin\SuperadminActivationForm;
use App\Livewire\Pages\InactiveAdminPage;
use App\Models\User;
use App\Providers\Filament\Traits\HasCorePanel;
use App\Traits\StorageManager;
use App\View\Components\InactiveServicePage;
use Brickx\MaintenanceSwitch\MaintenanceSwitchPlugin;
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

class SuperadminPanelProvider extends PanelProvider
{
    // use HasCorePanel;
    use StorageManager;

    public function panel(Panel $panel): Panel
    {
        $cookieKey = config('constants.cookies.superadmin_activation_key');
        $getCookie = $this->getCookie($cookieKey);

        $users = User::count();
        $registerComponent = InactiveAdminPage::class;

        // check superadmin activation
        if($users == 0 && is_null($getCookie)) {
            $registerComponent = SuperadminActivationForm::class;
        }
        
        if($users > 0 && !is_null($getCookie)) {
            $this->deleteCookie($cookieKey);
        }

        $panel = Common::applyCommon($panel, Platform::Superadmin);
        $modelUser = 'User';
        $modelPage = 'Page';
        $modelPageSections = 'PageSections';
        $modelSettingsApp = 'SettingsApp';
        $modelSettingsSocials = 'SettingsSocials';
        $modelSettingsTokens = 'SettingsTokens';
        $modelSettingsUser = 'SettingsUser';
        $modelCategories = 'Categories';
        $modelPosts = 'Posts';
        $modelProfiles = 'Profiles';
        $modelTestimonials = 'Testimonials';
        $modelGalleryImages = 'GalleryImages';
        $modelContentSmall = 'ContentSmall';
        $modelContentLarge = 'ContentLarge';
        $modelComments = 'Comments';
        $modelReactions = 'Reactions';
        $modelRatings = 'Ratings';
        $modelBroadcasts = 'Broadcasts';
        $modelGuests = 'Guests';
        $modelContactForm = 'ContactForm';
        $modelNewsletterSubscribers = 'NewsletterSubscribers';
        $modelNewsletterMessages = 'NewsletterMessages';
        $modelNewsletterLogs = 'NewsletterLogs';
        $modelDirectMessages = 'DirectMessages';
        $modelDirectReplies = 'DirectReplies';
        $modelTeamMembers = 'TeamMembers';       
        $modelTimelines = 'Timelines';
        $modelTimelineRecords = 'TimelineRecords';
        $modelTimelineImages = 'TimelineImages';
        $modelTimelineAudios = 'TimelineAudios';
        $modelTimelineVideos = 'TimelineVideos';
        $modelLogs = 'Logs';
        $modelLogRecords = 'LogRecords';
        $modelInfiniteScrollImages = 'InfiniteScrollImages';
        $modelInfiniteScrollNotes = 'InfiniteScrollNotes';

        return $panel
            ->registration($registerComponent)
            ->brandName('SuperAdmin CPanel')

            // RESOURCES SECTION
            ->discoverResources(in: app_path("Filament/Models/$modelUser/Resources"), for: "App\\Filament\\Models\\$modelUser\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelUser/Pages"), for: "App\\Filament\\Models\\$modelUser\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelPage/Resources"), for: "App\\Filament\\Models\\$modelPage\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelPage/Pages"), for: "App\\Filament\\Models\\$modelPage\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelPageSections/Resources"), for: "App\\Filament\\Models\\$modelPageSections\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelPageSections/Pages"), for: "App\\Filament\\Models\\$modelPageSections\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelSettingsApp/Resources"), for: "App\\Filament\\Models\\$modelSettingsApp\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelSettingsApp/Pages"), for: "App\\Filament\\Models\\$modelSettingsApp\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelSettingsSocials/Resources"), for: "App\\Filament\\Models\\$modelSettingsSocials\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelSettingsSocials/Pages"), for: "App\\Filament\\Models\\$modelSettingsSocials\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelSettingsTokens/Resources"), for: "App\\Filament\\Models\\$modelSettingsTokens\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelSettingsTokens/Pages"), for: "App\\Filament\\Models\\$modelSettingsTokens\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelSettingsUser/Resources"), for: "App\\Filament\\Models\\$modelSettingsUser\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelSettingsUser/Pages"), for: "App\\Filament\\Models\\$modelSettingsUser\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelCategories/Resources"), for: "App\\Filament\\Models\\$modelCategories\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelCategories/Pages"), for: "App\\Filament\\Models\\$modelCategories\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelPosts/Resources"), for: "App\\Filament\\Models\\$modelPosts\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelPosts/Pages"), for: "App\\Filament\\Models\\$modelPosts\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelProfiles/Resources"), for: "App\\Filament\\Models\\$modelProfiles\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelProfiles/Pages"), for: "App\\Filament\\Models\\$modelProfiles\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelTestimonials/Resources"), for: "App\\Filament\\Models\\$modelTestimonials\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelTestimonials/Pages"), for: "App\\Filament\\Models\\$modelTestimonials\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelGalleryImages/Resources"), for: "App\\Filament\\Models\\$modelGalleryImages\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelGalleryImages/Pages"), for: "App\\Filament\\Models\\$modelGalleryImages\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelContentSmall/Resources"), for: "App\\Filament\\Models\\$modelContentSmall\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelContentSmall/Pages"), for: "App\\Filament\\Models\\$modelContentSmall\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelContentLarge/Resources"), for: "App\\Filament\\Models\\$modelContentLarge\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelContentLarge/Pages"), for: "App\\Filament\\Models\\$modelContentLarge\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelComments/Resources"), for: "App\\Filament\\Models\\$modelComments\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelComments/Pages"), for: "App\\Filament\\Models\\$modelComments\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelReactions/Resources"), for: "App\\Filament\\Models\\$modelReactions\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelReactions/Pages"), for: "App\\Filament\\Models\\$modelReactions\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelRatings/Resources"), for: "App\\Filament\\Models\\$modelRatings\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelRatings/Pages"), for: "App\\Filament\\Models\\$modelRatings\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelBroadcasts/Resources"), for: "App\\Filament\\Models\\$modelBroadcasts\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelBroadcasts/Pages"), for: "App\\Filament\\Models\\$modelBroadcasts\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelGuests/Resources"), for: "App\\Filament\\Models\\$modelGuests\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelGuests/Pages"), for: "App\\Filament\\Models\\$modelGuests\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelContactForm/Resources"), for: "App\\Filament\\Models\\$modelContactForm\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelContactForm/Pages"), for: "App\\Filament\\Models\\$modelContactForm\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelNewsletterSubscribers/Resources"), for: "App\\Filament\\Models\\$modelNewsletterSubscribers\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelNewsletterSubscribers/Pages"), for: "App\\Filament\\Models\\$modelNewsletterSubscribers\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelNewsletterMessages/Resources"), for: "App\\Filament\\Models\\$modelNewsletterMessages\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelNewsletterMessages/Pages"), for: "App\\Filament\\Models\\$modelNewsletterMessages\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelNewsletterLogs/Resources"), for: "App\\Filament\\Models\\$modelNewsletterLogs\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelNewsletterLogs/Pages"), for: "App\\Filament\\Models\\$modelNewsletterLogs\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelDirectMessages/Resources"), for: "App\\Filament\\Models\\$modelDirectMessages\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelDirectMessages/Pages"), for: "App\\Filament\\Models\\$modelDirectMessages\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelDirectReplies/Resources"), for: "App\\Filament\\Models\\$modelDirectReplies\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelDirectReplies/Pages"), for: "App\\Filament\\Models\\$modelDirectReplies\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelTeamMembers/Resources"), for: "App\\Filament\\Models\\$modelTeamMembers\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelTeamMembers/Pages"), for: "App\\Filament\\Models\\$modelTeamMembers\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelTimelines/Resources"), for: "App\\Filament\\Models\\$modelTimelines\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelTimelines/Pages"), for: "App\\Filament\\Models\\$modelTimelines\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelTimelineRecords/Resources"), for: "App\\Filament\\Models\\$modelTimelineRecords\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelTimelineRecords/Pages"), for: "App\\Filament\\Models\\$modelTimelineRecords\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelTimelineImages/Resources"), for: "App\\Filament\\Models\\$modelTimelineImages\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelTimelineImages/Pages"), for: "App\\Filament\\Models\\$modelTimelineImages\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelTimelineAudios/Resources"), for: "App\\Filament\\Models\\$modelTimelineAudios\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelTimelineAudios/Pages"), for: "App\\Filament\\Models\\$modelTimelineAudios\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelTimelineVideos/Resources"), for: "App\\Filament\\Models\\$modelTimelineVideos\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelTimelineVideos/Pages"), for: "App\\Filament\\Models\\$modelTimelineVideos\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelLogs/Resources"), for: "App\\Filament\\Models\\$modelLogs\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelLogs/Pages"), for: "App\\Filament\\Models\\$modelLogs\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelLogRecords/Resources"), for: "App\\Filament\\Models\\$modelLogRecords\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelLogRecords/Pages"), for: "App\\Filament\\Models\\$modelLogRecords\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelInfiniteScrollImages/Resources"), for: "App\\Filament\\Models\\$modelInfiniteScrollImages\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelInfiniteScrollImages/Pages"), for: "App\\Filament\\Models\\$modelInfiniteScrollImages\\Pages")

            ->discoverResources(in: app_path("Filament/Models/$modelInfiniteScrollNotes/Resources"), for: "App\\Filament\\Models\\$modelInfiniteScrollNotes\\Resources")
            ->discoverPages(in: app_path("Filament/Models/$modelInfiniteScrollNotes/Pages"), for: "App\\Filament\\Models\\$modelInfiniteScrollNotes\\Pages")

            // WIDGETS SECTION
            ->discoverWidgets(in: app_path("Filament/Models/$modelUser/Widgets"), for: "App\\Filament\\Models\\$modelUser\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelPage/Widgets"), for: "App\\Filament\\Models\\$modelPage\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelPageSections/Widgets"), for: "App\\Filament\\Models\\$modelPageSections\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelSettingsApp/Widgets"), for: "App\\Filament\\Models\\$modelSettingsApp\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelSettingsSocials/Widgets"), for: "App\\Filament\\Models\\$modelSettingsSocials\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelSettingsTokens/Widgets"), for: "App\\Filament\\Models\\$modelSettingsTokens\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelSettingsUser/Widgets"), for: "App\\Filament\\Models\\$modelSettingsUser\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelCategories/Widgets"), for: "App\\Filament\\Models\\$modelCategories\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelPosts/Widgets"), for: "App\\Filament\\Models\\$modelPosts\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelProfiles/Widgets"), for: "App\\Filament\\Models\\$modelProfiles\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelTestimonials/Widgets"), for: "App\\Filament\\Models\\$modelTestimonials\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelGalleryImages/Widgets"), for: "App\\Filament\\Models\\$modelGalleryImages\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelContentSmall/Widgets"), for: "App\\Filament\\Models\\$modelContentSmall\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelContentLarge/Widgets"), for: "App\\Filament\\Models\\$modelContentLarge\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelComments/Widgets"), for: "App\\Filament\\Models\\$modelComments\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelReactions/Widgets"), for: "App\\Filament\\Models\\$modelReactions\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelRatings/Widgets"), for: "App\\Filament\\Models\\$modelRatings\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelBroadcasts/Widgets"), for: "App\\Filament\\Models\\$modelBroadcasts\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelGuests/Widgets"), for: "App\\Filament\\Models\\$modelGuests\\Widgets")            
            ->discoverWidgets(in: app_path("Filament/Models/$modelContactForm/Widgets"), for: "App\\Filament\\Models\\$modelContactForm\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelNewsletterSubscribers/Widgets"), for: "App\\Filament\\Models\\$modelNewsletterSubscribers\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelNewsletterMessages/Widgets"), for: "App\\Filament\\Models\\$modelNewsletterMessages\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelNewsletterLogs/Widgets"), for: "App\\Filament\\Models\\$modelNewsletterLogs\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelDirectMessages/Widgets"), for: "App\\Filament\\Models\\$modelDirectMessages\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelDirectReplies/Widgets"), for: "App\\Filament\\Models\\$modelDirectReplies\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelTeamMembers/Widgets"), for: "App\\Filament\\Models\\$modelTeamMembers\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelTimelines/Widgets"), for: "App\\Filament\\Models\\$modelTimelines\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelTimelineRecords/Widgets"), for: "App\\Filament\\Models\\$modelTimelineRecords\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelTimelineImages/Widgets"), for: "App\\Filament\\Models\\$modelTimelineImages\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelTimelineAudios/Widgets"), for: "App\\Filament\\Models\\$modelTimelineAudios\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelTimelineVideos/Widgets"), for: "App\\Filament\\Models\\$modelTimelineVideos\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelLogs/Widgets"), for: "App\\Filament\\Models\\$modelLogs\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelLogRecords/Widgets"), for: "App\\Filament\\Models\\$modelLogRecords\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelInfiniteScrollImages/Widgets"), for: "App\\Filament\\Models\\$modelInfiniteScrollImages\\Widgets")
            ->discoverWidgets(in: app_path("Filament/Models/$modelInfiniteScrollNotes/Widgets"), for: "App\\Filament\\Models\\$modelInfiniteScrollNotes\\Widgets")
            
            ->widgets([
                // Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                AllowSuperadminOnly::class
            ])
            ->plugins([
                // \BezhanSalleh\FilamentShield\FilamentShieldPlugin::make(),
                MaintenanceSwitchPlugin::make()
            ]);
    }
}
