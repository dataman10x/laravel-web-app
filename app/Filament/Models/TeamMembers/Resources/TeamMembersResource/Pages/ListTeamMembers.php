<?php

namespace App\Filament\Models\TeamMembers\Resources\TeamMembersResource\Pages;

use App\Filament\Models\TeamMembers\Resources\TeamMembersResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTeamMembers extends ListRecords
{
    protected static string $resource = TeamMembersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
