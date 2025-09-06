<?php

namespace App\Filament\Models\GalleryImages\Resources\GalleryImagesResource\Pages;

use App\Filament\Models\GalleryImages\Resources\GalleryImagesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateGalleryImages extends CreateRecord
{
    protected static string $resource = GalleryImagesResource::class;
}
