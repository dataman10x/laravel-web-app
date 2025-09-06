<?php

namespace App\Filament\Models\DirectReplies\Resources\DirectRepliesResource\Pages;

use App\Filament\Models\DirectReplies\Resources\DirectRepliesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDirectReplies extends ListRecords
{
    protected static string $resource = DirectRepliesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
