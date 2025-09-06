<?php

namespace App\Filament\Models\ContentLarge\Resources\ContentLargeResource\Pages;

use App\Filament\Models\ContentLarge\Resources\ContentLargeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContentLarge extends EditRecord
{
    protected static string $resource = ContentLargeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
