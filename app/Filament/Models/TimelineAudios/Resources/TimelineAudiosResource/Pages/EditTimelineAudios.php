<?php

namespace App\Filament\Models\TimelineAudios\Resources\TimelineAudiosResource\Pages;

use App\Filament\Models\TimelineAudios\Resources\TimelineAudiosResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTimelineAudios extends EditRecord
{
    protected static string $resource = TimelineAudiosResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
