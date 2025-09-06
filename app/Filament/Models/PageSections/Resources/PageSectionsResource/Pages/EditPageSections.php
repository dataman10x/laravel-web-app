<?php

namespace App\Filament\Models\PageSections\Resources\PageSectionsResource\Pages;

use App\Filament\Models\PageSections\Resources\PageSectionsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPageSections extends EditRecord
{
    protected static string $resource = PageSectionsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
