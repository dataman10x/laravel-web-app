<?php

namespace App\Filament\Models\LogRecords\Resources\LogRecordsResource\Pages;

use App\Filament\Models\LogRecords\Resources\LogRecordsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLogRecords extends EditRecord
{
    protected static string $resource = LogRecordsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
