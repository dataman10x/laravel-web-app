<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class AppInfoWidget extends Widget
{
    protected static string $view = 'filament.widgets.app-info-widget';
    protected static bool $isDiscovered = FILAMENT_NAV['is_discoverable_app_info'];

    protected function getViewData(): array
    {
        return [
            'info' => self::getInfo()
        ];
    }

    protected static function getInfo()
    {
        $info = [
            'name' => CREATING_APP_NAME,
            'description' => CREATING_APP_DESCRIPTION,
            'tagline' => CREATING_APP_TAGLINE,
            'version' => 'v' . env('APP_VERSION')
        ];

        return $info;
    }
}
