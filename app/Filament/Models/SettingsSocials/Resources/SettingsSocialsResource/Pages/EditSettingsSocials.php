<?php

namespace App\Filament\Models\SettingsSocials\Resources\SettingsSocialsResource\Pages;

use App\Filament\Models\SettingsSocials\Resources\SettingsSocialsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSettingsSocials extends EditRecord
{
    protected static string $resource = SettingsSocialsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
