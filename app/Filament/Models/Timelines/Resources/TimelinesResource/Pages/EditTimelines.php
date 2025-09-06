<?php

namespace App\Filament\Models\Timelines\Resources\TimelinesResource\Pages;

use App\Filament\Models\Timelines\Resources\TimelinesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTimelines extends EditRecord
{
    protected static string $resource = TimelinesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
