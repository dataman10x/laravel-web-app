<?php

namespace App\Filament\Models\LogRecords\Resources\LogRecordsResource\Pages;

use App\Filament\Models\LogRecords\Resources\LogRecordsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLogRecords extends CreateRecord
{
    protected static string $resource = LogRecordsResource::class;
}
