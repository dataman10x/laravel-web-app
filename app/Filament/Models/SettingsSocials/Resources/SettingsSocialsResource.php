<?php

namespace App\Filament\Models\SettingsSocials\Resources;

use App\Filament\Models\SettingsSocials\Resources\SettingsSocialsResource\Pages;
use App\Filament\Models\SettingsSocials\Resources\SettingsSocialsResource\RelationManagers;
use App\Models\SettingsSocials;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class SettingsSocialsResource extends Resource
{
    protected static ?string $model = SettingsSocials::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['settings_socials']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['settings_socials']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['settings_socials']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['settings_socials']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['settings_socials']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['settings_socials']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['settings_socials']['sort'];

    public static function form(Form $form): Form
    {
        $booleanEnums = config('constants.boolean_enum_type_1');

        return $form
            ->schema([
                Forms\Components\TextInput::make('id')
                    ->label('Social Name')
                    ->helperText('Name is fixed by the App')
                    ->disabled(),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\TextInput::make('url')
                    ->helperText("Full link should begin with https:// (Not applicatble to Email & Phone)")
                    ->maxLength(255),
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
                Tables\Columns\TextColumn::make('url')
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
            'index' => Pages\ListSettingsSocials::route('/'),
            'create' => Pages\CreateSettingsSocials::route('/create'),
            'edit' => Pages\EditSettingsSocials::route('/{record}/edit'),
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
