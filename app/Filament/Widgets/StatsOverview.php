<?php

namespace App\Filament\Widgets;

use App\Models\Comments;
use App\Models\ContactForm;
use App\Models\GalleryImages;
use App\Models\Posts;
use App\Models\Ratings;
use App\Models\Reactions;
use App\Models\Replies;
use App\Models\User;
use App\Traits\NumbersUtility;
use App\Traits\SmartViews;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    use SmartViews, NumbersUtility;

    protected static bool $isDiscovered = FILAMENT_NAV['is_discoverable_stat_overview'];
    protected static ?int $sort = FILAMENT_NAV['stat_overview_sort'];
    protected static ?string $pollingInterval = FILAMENT_NAV['polling_interval'];
    protected ?string $heading = "Analytics";
    protected ?string $description = "An overview of some analytics.";

    protected function getStats(): array
    {
        $booleanEnums = config('constants.boolean_enum_type_1');
        $postEnums = config('constants.post_enum_type_1');
        $user = Auth::user();

        $totalUsers = $this->numberForHumans(User::whereNot('id', config('constants.superadmin_id'))->count());
        $totalViews = $this->numberForHumans($this->getViews(User::class));
        $mySentMails = $this->numberForHumans(ContactForm::where('user_id', $user->id??null)->count());
        $userSentMails = $this->numberForHumans(ContactForm::whereNotNull('user_id')->count());
        $guestSentMails = $this->numberForHumans(ContactForm::whereNull('user_id')->count());
        $totalPosts = $this->numberForHumans(Posts::where('status', $postEnums[0])->count());
        $totalComments = $this->numberForHumans(Comments::count());
        $totalReplies = $this->numberForHumans(Replies::count());
        $totalReactions = $this->numberForHumans(Reactions::count());
        $totalRatings = Ratings::avg('rating');
        $totalRatingsArr = Ratings::pluck('rating')->toArray();
        $imagesRecord = GalleryImages::pluck('image');
        $totalImages = 0;
        foreach ($imagesRecord as $key => $image) {
            $num = count($image);
            $totalImages += $num;
        }
        
        $getRoles = config('constants.roles');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];

        $isAdmin = $user->hasAnyRole($adminRoles);

        return [
            Stat::make('Users', $totalUsers)
                ->description('Total Active Users')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
            Stat::make('Views', $totalViews)
                ->description('Site Unique Views')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),
            Stat::make('My Mails', $mySentMails)
                ->description('Mails sent by me')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success'),
            Stat::make('Users Mails', $userSentMails)
                ->description('Total Mails sent by Users')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success')
                ->extraAttributes([
                    'class' => $isAdmin?"block":"hidden"
                ]),
            Stat::make('Guests Mails', $guestSentMails)
                ->description('Total Mails sent by Guests')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success')
                ->extraAttributes([
                    'class' => $isAdmin?"block":"hidden"
                ]),
            Stat::make('Images', $totalImages)
                ->description('Uploaded Images')
                ->descriptionIcon('heroicon-m-photo')
                ->color('success'),
            Stat::make('Posts', $totalPosts)
                ->description('Published Posts')
                ->descriptionIcon('heroicon-m-pencil')
                ->color('success'),
            Stat::make('Comments', $totalComments)
                ->description('Posts & Pages Comments')
                ->descriptionIcon('heroicon-m-chat-bubble-bottom-center-text')
                ->color('success'),
            Stat::make('Replies', $totalReplies)
                ->description('Posts & Pages Replies')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('success'),
            Stat::make('Reactions', $totalReactions)
                ->description('Total Likes on comments & replies')
                ->descriptionIcon('heroicon-m-hand-thumb-up')
                ->color('success'),
            Stat::make('Ratings', $totalRatings)
                ->description('Average Rating of Posts and Pages')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart($totalRatingsArr)
                ->color('info'),
        ];
    }

    protected function getHeading(): ?string
    {
        return "Analytics";
    }

    protected function getDescription(): ?string
    {
        return "An overview of some analytics.";
    }

    public function getDisplayName(): string {
        return MULTIWIDGET_DISPLAY_NAME['stats'];
    }
}
