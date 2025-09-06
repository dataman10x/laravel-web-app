<?php

namespace App\Filament\Models\NewsletterLogs\Resources\NewsletterLogsResource\Pages;

use App\Filament\Models\NewsletterLogs\Resources\NewsletterLogsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsletterLogs extends CreateRecord
{
    protected static string $resource = NewsletterLogsResource::class;
}
