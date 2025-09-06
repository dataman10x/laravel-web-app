<?php

namespace App\Filament\Models\Page\Resources\PageResource\Pages;

use App\Filament\Models\Page\Resources\PageResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;
}
