<?php

namespace App\Filament\Models\ContentSmall\Resources\ContentSmallResource\Pages;

use App\Filament\Models\ContentSmall\Resources\ContentSmallResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContentSmalls extends ListRecords
{
    protected static string $resource = ContentSmallResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
