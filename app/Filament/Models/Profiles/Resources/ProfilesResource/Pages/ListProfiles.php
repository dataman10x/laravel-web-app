<?php

namespace App\Filament\Models\Profiles\Resources\ProfilesResource\Pages;

use App\Filament\Models\Profiles\Resources\ProfilesResource;
use App\Models\Profiles;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;

class ListProfiles extends ListRecords
{
    protected static string $resource = ProfilesResource::class;

    public function mount(): void
    {
        $getSetting = Profiles::find(Auth::id());
        if(is_null($getSetting)) {
            FilamentView::registerRenderHook(
                TablesRenderHook::TOOLBAR_START,
                function () {
                    return Blade::render('<x-filament::button tag="a" href="{{ $link }}" title="Create New Profile">New Profile</x-filament::button>', [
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
            // ->hidden(function () {
            //    $getSetting = Profiles::find(Auth::id());
            //    return is_null($getSetting)? false: true;
            // }),
        ];
    }
}
