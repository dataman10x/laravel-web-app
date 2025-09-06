<?php

namespace App\Filament\Models\SettingsUser\Resources\SettingsUserResource\Pages;

use App\Filament\Models\SettingsUser\Resources\SettingsUserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSettingsUser extends EditRecord
{
    protected static string $resource = SettingsUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
