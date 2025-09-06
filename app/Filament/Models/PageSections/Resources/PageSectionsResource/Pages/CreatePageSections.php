<?php

namespace App\Filament\Models\PageSections\Resources\PageSectionsResource\Pages;

use App\Filament\Models\PageSections\Resources\PageSectionsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePageSections extends CreateRecord
{
    protected static string $resource = PageSectionsResource::class;
}
