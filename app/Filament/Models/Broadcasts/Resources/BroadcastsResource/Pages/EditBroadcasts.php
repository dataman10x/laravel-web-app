<?php

namespace App\Filament\Models\Broadcasts\Resources\BroadcastsResource\Pages;

use App\Filament\Models\Broadcasts\Resources\BroadcastsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBroadcasts extends EditRecord
{
    protected static string $resource = BroadcastsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
