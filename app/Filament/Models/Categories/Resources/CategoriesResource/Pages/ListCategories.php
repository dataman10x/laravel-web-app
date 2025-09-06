<?php

namespace App\Filament\Models\Categories\Resources\CategoriesResource\Pages;

use App\Filament\Models\Categories\Resources\CategoriesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Blade;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoriesResource::class;

    public function mount(): void
    {
        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_START,
            function () {
                return Blade::render('<x-filament::button tag="a" href="{{ $link }}" title="Create New Page Category">New Post Category</x-filament::button>', [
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
