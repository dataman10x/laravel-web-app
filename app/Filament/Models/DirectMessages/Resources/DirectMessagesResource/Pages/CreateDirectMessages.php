<?php

namespace App\Filament\Models\DirectMessages\Resources\DirectMessagesResource\Pages;

use App\Filament\Models\DirectMessages\Resources\DirectMessagesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDirectMessages extends CreateRecord
{
    protected static string $resource = DirectMessagesResource::class;
}
