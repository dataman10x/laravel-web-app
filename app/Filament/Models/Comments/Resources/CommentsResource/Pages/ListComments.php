<?php

namespace App\Filament\Models\Comments\Resources\CommentsResource\Pages;

use App\Filament\Models\Comments\Resources\CommentsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListComments extends ListRecords
{
    protected static string $resource = CommentsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
