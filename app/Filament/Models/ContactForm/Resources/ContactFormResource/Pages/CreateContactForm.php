<?php

namespace App\Filament\Models\ContactForm\Resources\ContactFormResource\Pages;

use App\Filament\Models\ContactForm\Resources\ContactFormResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateContactForm extends CreateRecord
{
    protected static string $resource = ContactFormResource::class;
}
