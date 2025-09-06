<?php

namespace App\Filament\Models\SettingsApp\Resources\SettingsAppResource\Pages;

use App\Filament\Models\SettingsApp\Resources\SettingsAppResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSettingsApps extends ListRecords
{
    protected static string $resource = SettingsAppResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
