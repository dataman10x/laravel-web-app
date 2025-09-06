<?php

namespace App\Filament\Models\TimelineRecords\Resources\TimelineRecordsResource\Pages;

use App\Filament\Models\TimelineRecords\Resources\TimelineRecordsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Blade;

class ListTimelineRecords extends ListRecords
{
    protected static string $resource = TimelineRecordsResource::class;

    public function mount(): void
    {
        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_START,
            function () {
                return Blade::render('<x-filament::button tag="a" href="{{ $link }}" title="Create New Timeline Record">New Timeline Record</x-filament::button>', [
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
