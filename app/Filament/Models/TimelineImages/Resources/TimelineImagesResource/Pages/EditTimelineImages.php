<?php

namespace App\Filament\Models\TimelineImages\Resources\TimelineImagesResource\Pages;

use App\Filament\Models\TimelineImages\Resources\TimelineImagesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTimelineImages extends EditRecord
{
    protected static string $resource = TimelineImagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
