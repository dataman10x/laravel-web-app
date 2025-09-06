<?php

namespace App\Filament\Models\InfiniteScrollImages\Resources\InfiniteScrollImagesResource\Pages;

use App\Filament\Models\InfiniteScrollImages\Resources\InfiniteScrollImagesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInfiniteScrollImages extends EditRecord
{
    protected static string $resource = InfiniteScrollImagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
