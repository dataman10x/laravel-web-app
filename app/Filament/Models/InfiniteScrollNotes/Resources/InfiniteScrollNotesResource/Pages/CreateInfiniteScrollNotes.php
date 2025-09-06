<?php

namespace App\Filament\Models\InfiniteScrollNotes\Resources\InfiniteScrollNotesResource\Pages;

use App\Filament\Models\InfiniteScrollNotes\Resources\InfiniteScrollNotesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateInfiniteScrollNotes extends CreateRecord
{
    protected static string $resource = InfiniteScrollNotesResource::class;
}
