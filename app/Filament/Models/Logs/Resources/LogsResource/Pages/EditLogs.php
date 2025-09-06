<?php

namespace App\Filament\Models\Logs\Resources\LogsResource\Pages;

use App\Filament\Models\Logs\Resources\LogsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLogs extends EditRecord
{
    protected static string $resource = LogsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
