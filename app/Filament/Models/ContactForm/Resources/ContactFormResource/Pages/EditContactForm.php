<?php

namespace App\Filament\Models\ContactForm\Resources\ContactFormResource\Pages;

use App\Filament\Models\ContactForm\Resources\ContactFormResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditContactForm extends EditRecord
{
    protected static string $resource = ContactFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()
            ->disabled(function(): bool {
                return true;
            });
    }
}
