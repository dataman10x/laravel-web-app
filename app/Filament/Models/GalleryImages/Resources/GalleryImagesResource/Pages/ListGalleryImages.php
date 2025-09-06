<?php

namespace App\Filament\Models\GalleryImages\Resources\GalleryImagesResource\Pages;

use App\Filament\Models\GalleryImages\Resources\GalleryImagesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Blade;

class ListGalleryImages extends ListRecords
{
    protected static string $resource = GalleryImagesResource::class;

    public function mount(): void
    {
        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_START,
            function () {
                return Blade::render('<x-filament::button tag="a" href="{{ $link }}" title="Create New Gallery Image">New Gallery Image</x-filament::button>', [
                    'link' => self::$resource::getUrl('create')
                ]);
            }
        );
    
        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
