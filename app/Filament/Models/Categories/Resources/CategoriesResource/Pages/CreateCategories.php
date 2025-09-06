<?php

namespace App\Filament\Models\Categories\Resources\CategoriesResource\Pages;

use App\Filament\Models\Categories\Resources\CategoriesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCategories extends CreateRecord
{
    protected static string $resource = CategoriesResource::class;
}
