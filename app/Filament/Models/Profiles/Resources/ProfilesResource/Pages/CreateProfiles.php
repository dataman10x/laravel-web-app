<?php

namespace App\Filament\Models\Profiles\Resources\ProfilesResource\Pages;

use App\Filament\Models\Profiles\Resources\ProfilesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProfiles extends CreateRecord
{
    protected static string $resource = ProfilesResource::class;
}
