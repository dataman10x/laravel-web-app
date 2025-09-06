<?php

namespace App\Filament\Models\Reactions\Resources\ReactionsResource\Pages;

use App\Filament\Models\Reactions\Resources\ReactionsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReactions extends EditRecord
{
    protected static string $resource = ReactionsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
