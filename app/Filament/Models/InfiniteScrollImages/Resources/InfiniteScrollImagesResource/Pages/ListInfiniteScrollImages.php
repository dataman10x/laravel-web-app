<?php

namespace App\Filament\Models\InfiniteScrollImages\Resources\InfiniteScrollImagesResource\Pages;

use App\Filament\Models\InfiniteScrollImages\Resources\InfiniteScrollImagesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Blade;

class ListInfiniteScrollImages extends ListRecords
{
    protected static string $resource = InfiniteScrollImagesResource::class;

    public function mount(): void
    {
        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_START,
            function () {
                return Blade::render('<x-filament::button tag="a" href="{{ $link }}" title="Create New Infinite Scroll Images">New Infinite Scroll Images</x-filament::button>', [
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
