<?php

namespace App\Filament\Models\SettingsUser\Resources\SettingsUserResource\Pages;

use App\Filament\Models\SettingsUser\Resources\SettingsUserResource;
use App\Models\SettingsUser;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;

class ListSettingsUsers extends ListRecords
{
    protected static string $resource = SettingsUserResource::class;

    public function mount(): void
    {
        $getSetting = SettingsUser::find(Auth::id());
        if(is_null($getSetting)) {
            FilamentView::registerRenderHook(
                TablesRenderHook::TOOLBAR_START,
                function () {
                    return Blade::render('<x-filament::button tag="a" href="{{ $link }}" title="Create New Settings">New Settings</x-filament::button>', [
                        'link' => self::$resource::getUrl('create')
                    ]);
                }
            );
        }
    
        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make()
            //     ->hidden(function () {
            //        $getSetting = SettingsUser::find(Auth::id());
            //        return is_null($getSetting)? false: true;
            //     }),
        ];
    }
}
