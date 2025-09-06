<?php

namespace App\Filament\Models\TimelineRecords\Resources\TimelineRecordsResource\Pages;

use App\Filament\Models\TimelineRecords\Resources\TimelineRecordsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTimelineRecords extends CreateRecord
{
    protected static string $resource = TimelineRecordsResource::class;
}
