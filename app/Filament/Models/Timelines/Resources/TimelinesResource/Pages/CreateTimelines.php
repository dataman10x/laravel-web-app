<?php

namespace App\Filament\Models\Timelines\Resources\TimelinesResource\Pages;

use App\Filament\Models\Timelines\Resources\TimelinesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTimelines extends CreateRecord
{
    protected static string $resource = TimelinesResource::class;
}
