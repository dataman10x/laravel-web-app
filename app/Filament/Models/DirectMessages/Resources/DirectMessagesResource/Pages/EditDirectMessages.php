<?php

namespace App\Filament\Models\DirectMessages\Resources\DirectMessagesResource\Pages;

use App\Filament\Models\DirectMessages\Resources\DirectMessagesResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditDirectMessages extends EditRecord
{
    protected static string $resource = DirectMessagesResource::class;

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
