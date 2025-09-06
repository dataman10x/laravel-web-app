<?php

namespace App\Filament\Models\ContentLarge\Resources\ContentLargeResource\Pages;

use App\Filament\Models\ContentLarge\Resources\ContentLargeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContentLarges extends ListRecords
{
    protected static string $resource = ContentLargeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
