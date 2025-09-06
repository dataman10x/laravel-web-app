<?php

namespace App\Filament\Models\Ratings\Resources\RatingsResource\Pages;

use App\Filament\Models\Ratings\Resources\RatingsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRatings extends EditRecord
{
    protected static string $resource = RatingsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
