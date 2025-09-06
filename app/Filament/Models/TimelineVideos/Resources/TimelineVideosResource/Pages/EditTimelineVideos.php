<?php

namespace App\Filament\Models\TimelineVideos\Resources\TimelineVideosResource\Pages;

use App\Filament\Models\TimelineVideos\Resources\TimelineVideosResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTimelineVideos extends EditRecord
{
    protected static string $resource = TimelineVideosResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
