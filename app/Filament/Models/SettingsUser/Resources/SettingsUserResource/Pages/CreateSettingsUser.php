<?php

namespace App\Filament\Models\SettingsUser\Resources\SettingsUserResource\Pages;

use App\Filament\Models\SettingsUser\Resources\SettingsUserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSettingsUser extends CreateRecord
{
    protected static string $resource = SettingsUserResource::class;
}
