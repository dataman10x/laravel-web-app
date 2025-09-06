<?php

namespace App\Filament\Models\SettingsApp\Resources;

use App\Filament\Models\SettingsApp\Resources\SettingsAppResource\Pages;
use App\Filament\Models\SettingsApp\Resources\SettingsAppResource\RelationManagers;
use App\Models\SettingsApp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class SettingsAppResource extends Resource
{
    protected static ?string $model = SettingsApp::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['settings_app']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['settings_app']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['settings_app']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['settings_app']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['settings_app']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['settings_app']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['settings_app']['sort'];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        $booleanEnums = config('constants.boolean_enum_type_1');
        
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                Tables\Columns\IconColumn::make('status')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->status == $booleanEnums[0]? true: false;
                        return $res;
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('gray')
                    ->default(true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->formatStateUsing(function ($record) {
                        $timeAgo = $record->created_at->diffForHumans();
                        return $timeAgo;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettingsApps::route('/'),
            'create' => Pages\CreateSettingsApp::route('/create'),
            'edit' => Pages\EditSettingsApp::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() < 1 ? 'warning': 'primary';
    }

    public function isTableRecordSelectable(): ?bool
    {
        $ownerUser = Auth::user();
        $getRoles = config('constants.roles');
        return $ownerUser->hasAnyRole([$getRoles['superadmin'], $getRoles['admin']]);
    }
}
