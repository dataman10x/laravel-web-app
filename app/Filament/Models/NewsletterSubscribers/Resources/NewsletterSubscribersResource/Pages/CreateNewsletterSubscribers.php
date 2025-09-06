<?php

namespace App\Filament\Models\NewsletterSubscribers\Resources\NewsletterSubscribersResource\Pages;

use App\Filament\Models\NewsletterSubscribers\Resources\NewsletterSubscribersResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsletterSubscribers extends CreateRecord
{
    protected static string $resource = NewsletterSubscribersResource::class;
}
