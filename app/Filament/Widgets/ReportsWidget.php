<?php

namespace App\Filament\Widgets;

use App\Livewire\Partials\SendScheduleNewsletters;
use App\Models\Categories;
use App\Models\ContentLarge;
use App\Models\ContentSmall;
use App\Models\GalleryImages;
use App\Models\Posts;
use App\Models\Profiles;
use App\Models\SettingsApp;
use App\Models\SettingsSocials;
use App\Models\User;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class ReportsWidget extends Widget
{
    protected static string $view = 'filament.widgets.reports-widget';
    protected static ?int $sort = FILAMENT_NAV['reports_widget_sort'];
    protected static bool $isDiscovered = FILAMENT_NAV['is_discoverable_reports_widget'];
    protected static ?int $colSpan = 2;
    
    protected function getViewData(): array
    {
        return [
            'info' => self::getInfo()
        ];
    }

    protected static function getInfo()
    {
        // send scheduled Newsletters
        $sendNewsletter = new SendScheduleNewsletters;
        $messages = $sendNewsletter->sendMessage();
        $reports = self::reports();

        $feedback = [...$messages, ...$reports];
        $count = count($feedback??[]);

        $info = [
            'count' => $count,
            'name' => "Prompts",
            'description' => "Useful info & tips",
            'version' => "Total: $count",
            'feedback' => $feedback
        ];

        return $info;
    }

    protected static function reports()
    {
        $getRoles = config('constants.roles');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];

        $reports = [];
        $booleanArr = config('constants.boolean_enum_type_1');
        $galleryArr = config('constants.gallery_enum_type_1');
        $usersCount = User::where('id', '<>', config('constants.superadmin_id'))->count();
        if($usersCount < 2) {
            $res = "You are the only User at the moment. Encourage more people to sign up.";
            array_push($reports, $res);
        }

        $me = Auth::user();
        $profile = Profiles::find($me->id);
        if(is_null($profile)) {
            $res = "Kindly setup your Profile page.";
            array_push($reports, $res);
        }

        if($me->hasAnyRole($adminRoles)) {

            $smallContent = ContentSmall::where('status', $booleanArr[0])->whereNull('data')->pluck('id')->toArray();
            if(count($smallContent??[]) > 0) {
                $ids = implode(', ', $smallContent);
                $res = "Section content still empty: $ids";
                array_push($reports, $res);
            }
    
            $largeContent = ContentLarge::where('status', $booleanArr[0])->whereNull('body')->pluck('id')->toArray();
            if(count($largeContent??[]) > 0) {
                $ids = implode(', ', $largeContent);
                $res = "Page content still empty: $ids";
                array_push($reports, $res);
            }
    
            $socials = SettingsSocials::where('status', $booleanArr[0])->whereNull('url')->pluck('id')->toArray();
            if(count($socials??[]) > 0) {
                $ids = implode(', ', $socials);
                $res = "Set-up these socials: $ids";
                array_push($reports, $res);
            }
    
            $settings = SettingsApp::where('status', $booleanArr[1])->pluck('id')->toArray();
            if(count($settings??[]) > 0) {
                $ids = implode(', ', $settings);
                $res = "Inactivated Settings: $ids";
                array_push($reports, $res);
            }
    
            $galleryCount = GalleryImages::where('placement', $galleryArr[0])->orWhere('placement', $galleryArr[2])->count();
            if($galleryCount == 0) {
                $res = "Upload images to the Gallery";
                array_push($reports, $res);
            }
    
            $postsCount = Posts::count();
            if($postsCount == 0) {
                $catgCount = Categories::count();
                if($catgCount == 0) {
                    $res = "Create Blog Categories first, then";
                    array_push($reports, $res);
                }
                $res = "Publish a post to Blog";
                array_push($reports, $res);
            }
        }

        return $reports;
    }

    public function getDisplayName(): string {
        return MULTIWIDGET_DISPLAY_NAME['reports'];
    }
}
