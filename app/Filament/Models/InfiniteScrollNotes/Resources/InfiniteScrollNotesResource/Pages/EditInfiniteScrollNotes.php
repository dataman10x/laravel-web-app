<?php

namespace App\Filament\Models\InfiniteScrollNotes\Resources\InfiniteScrollNotesResource\Pages;

use App\Filament\Models\InfiniteScrollNotes\Resources\InfiniteScrollNotesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInfiniteScrollNotes extends EditRecord
{
    protected static string $resource = InfiniteScrollNotesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
