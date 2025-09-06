<?php

namespace App\Filament\Models\TeamMembers\Resources\TeamMembersResource\Pages;

use App\Filament\Models\TeamMembers\Resources\TeamMembersResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTeamMembers extends CreateRecord
{
    protected static string $resource = TeamMembersResource::class;
}
