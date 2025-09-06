<?php

namespace App\Filament\Models\NewsletterLogs\Resources\NewsletterLogsResource\Pages;

use App\Filament\Models\NewsletterLogs\Resources\NewsletterLogsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNewsletterLogs extends ListRecords
{
    protected static string $resource = NewsletterLogsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
