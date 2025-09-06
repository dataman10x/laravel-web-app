<?php

namespace App\Filament\Models\ContactForm\Resources\ContactFormResource\Pages;

use App\Filament\Models\ContactForm\Resources\ContactFormResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContactForms extends ListRecords
{
    protected static string $resource = ContactFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
