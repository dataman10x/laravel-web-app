<?php

namespace App\Filament\Models\DirectMessages\Resources\DirectMessagesResource\Pages;

use App\Filament\Models\DirectMessages\Resources\DirectMessagesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDirectMessages extends ListRecords
{
    protected static string $resource = DirectMessagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
