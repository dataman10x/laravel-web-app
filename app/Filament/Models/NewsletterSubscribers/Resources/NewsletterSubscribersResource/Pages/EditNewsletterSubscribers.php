<?php

namespace App\Filament\Models\NewsletterSubscribers\Resources\NewsletterSubscribersResource\Pages;

use App\Filament\Models\NewsletterSubscribers\Resources\NewsletterSubscribersResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditNewsletterSubscribers extends EditRecord
{
    protected static string $resource = NewsletterSubscribersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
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
