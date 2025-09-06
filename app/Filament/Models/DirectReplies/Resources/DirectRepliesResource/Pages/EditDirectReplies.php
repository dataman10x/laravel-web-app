<?php

namespace App\Filament\Models\DirectReplies\Resources\DirectRepliesResource\Pages;

use App\Filament\Models\DirectReplies\Resources\DirectRepliesResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditDirectReplies extends EditRecord
{
    protected static string $resource = DirectRepliesResource::class;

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
