<?php

namespace App\Filament\Models\NewsletterMessages\Resources\NewsletterMessagesResource\Pages;

use App\Filament\Models\NewsletterMessages\Resources\NewsletterMessagesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNewsletterMessages extends ListRecords
{
    protected static string $resource = NewsletterMessagesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
