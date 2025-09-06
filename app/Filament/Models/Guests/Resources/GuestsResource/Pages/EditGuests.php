<?php

namespace App\Filament\Models\Guests\Resources\GuestsResource\Pages;

use App\Filament\Models\Guests\Resources\GuestsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGuests extends EditRecord
{
    protected static string $resource = GuestsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
