<?php

namespace App\Filament\Models\Guests\Resources\GuestsResource\Pages;

use App\Filament\Models\Guests\Resources\GuestsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateGuests extends CreateRecord
{
    protected static string $resource = GuestsResource::class;
}
