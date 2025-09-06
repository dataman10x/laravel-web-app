<?php

namespace App\Filament\Models\User\Resources\UserResource\Pages;

use App\Filament\Models\User\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    public function mount(): void
    {
        $getRoles = config('constants.roles');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin'],
            $getRoles['manager'],
            $getRoles['editor']
        ];
        $ownerUser = Auth::user();
        
        if($ownerUser->hasAnyRole($adminRoles)) {
            FilamentView::registerRenderHook(
                TablesRenderHook::TOOLBAR_START,
                function () {
                    return Blade::render('<x-filament::button tag="a" href="{{ $link }}" title="Create New User">New User</x-filament::button>', [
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
            // Actions\CreateAction::make(),
        ];
    }
}
