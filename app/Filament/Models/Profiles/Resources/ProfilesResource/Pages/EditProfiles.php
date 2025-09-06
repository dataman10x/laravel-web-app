<?php

namespace App\Filament\Models\Profiles\Resources\ProfilesResource\Pages;

use App\Filament\Models\Profiles\Resources\ProfilesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProfiles extends EditRecord
{
    protected static string $resource = ProfilesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
