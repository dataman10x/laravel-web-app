<?php

namespace App\Filament\Models\Comments\Resources\CommentsResource\Pages;

use App\Filament\Models\Comments\Resources\CommentsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateComments extends CreateRecord
{
    protected static string $resource = CommentsResource::class;
}
