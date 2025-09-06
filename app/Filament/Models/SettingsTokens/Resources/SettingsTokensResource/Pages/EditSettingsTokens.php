<?php

namespace App\Filament\Models\SettingsTokens\Resources\SettingsTokensResource\Pages;

use App\Filament\Models\SettingsTokens\Resources\SettingsTokensResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSettingsTokens extends EditRecord
{
    protected static string $resource = SettingsTokensResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
