<?php

namespace App\Filament\Models\NewsletterLogs\Resources\NewsletterLogsResource\Pages;

use App\Filament\Models\NewsletterLogs\Resources\NewsletterLogsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNewsletterLogs extends EditRecord
{
    protected static string $resource = NewsletterLogsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
