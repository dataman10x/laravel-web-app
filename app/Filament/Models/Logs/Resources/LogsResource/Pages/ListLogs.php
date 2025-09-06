<?php

namespace App\Filament\Models\Logs\Resources\LogsResource\Pages;

use App\Filament\Models\Logs\Resources\LogsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Blade;

class ListLogs extends ListRecords
{
    protected static string $resource = LogsResource::class;

    public function mount(): void
    {
        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_START,
            function () {
                return Blade::render('<x-filament::button tag="a" href="{{ $link }}" title="Create New Log Type">New Log Type</x-filament::button>', [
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
