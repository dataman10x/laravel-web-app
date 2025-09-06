<?php

namespace App\Filament\Models\Ratings\Resources\RatingsResource\Pages;

use App\Filament\Models\Ratings\Resources\RatingsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRatings extends CreateRecord
{
    protected static string $resource = RatingsResource::class;
}
