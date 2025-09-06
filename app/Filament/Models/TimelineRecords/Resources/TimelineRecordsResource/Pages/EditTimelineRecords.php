<?php

namespace App\Filament\Models\TimelineRecords\Resources\TimelineRecordsResource\Pages;

use App\Filament\Models\TimelineRecords\Resources\TimelineRecordsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTimelineRecords extends EditRecord
{
    protected static string $resource = TimelineRecordsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
