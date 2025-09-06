<?php

namespace App\Filament\Models\NewsletterMessages\Resources\NewsletterMessagesResource\Pages;

use App\Filament\Models\NewsletterMessages\Resources\NewsletterMessagesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsletterMessages extends CreateRecord
{
    protected static string $resource = NewsletterMessagesResource::class;
}
