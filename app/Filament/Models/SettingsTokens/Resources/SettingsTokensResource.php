<?php

namespace App\Filament\Models\SettingsTokens\Resources;

use App\Filament\Models\SettingsTokens\Resources\SettingsTokensResource\Pages;
use App\Filament\Models\SettingsTokens\Resources\SettingsTokensResource\RelationManagers;
use App\Models\SettingsTokens;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class SettingsTokensResource extends Resource
{
    protected static ?string $model = SettingsTokens::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['settings_tokens']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['settings_tokens']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['settings_tokens']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['settings_tokens']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['settings_tokens']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['settings_tokens']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['settings_tokens']['sort'];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('id')
                    ->label('Token Name')
                    ->helperText('Name is fixed by the App')
                    ->disabled(),
                Forms\Components\TextInput::make('data')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('data')
                    ->searchable(),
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
            'index' => Pages\ListSettingsTokens::route('/'),
            'create' => Pages\CreateSettingsTokens::route('/create'),
            'edit' => Pages\EditSettingsTokens::route('/{record}/edit'),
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
