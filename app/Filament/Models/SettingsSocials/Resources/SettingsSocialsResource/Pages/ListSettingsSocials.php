<?php

namespace App\Filament\Models\SettingsSocials\Resources\SettingsSocialsResource\Pages;

use App\Filament\Models\SettingsSocials\Resources\SettingsSocialsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSettingsSocials extends ListRecords
{
    protected static string $resource = SettingsSocialsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
