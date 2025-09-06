<?php

namespace App\Filament\Models\SettingsUser\Resources;

use App\Filament\Models\SettingsUser\Resources\SettingsUserResource\Pages;
use App\Filament\Models\SettingsUser\Resources\SettingsUserResource\RelationManagers;
use App\Models\SettingsUser;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class SettingsUserResource extends Resource
{
    protected static ?string $model = SettingsUser::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['settings_user']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['settings_user']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['settings_user']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['settings_user']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['settings_user']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['settings_user']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['settings_user']['sort'];

    public static function form(Form $form): Form
    {
        $booleanEnums = config('constants.boolean_enum_type_1');
        $me = Auth::user();

        return $form
            ->schema([
                Forms\Components\Select::make('id')
                    ->label("User")
                    ->helperText("Set to: $me->fullname")
                    ->options(User::whereId($me->id)->pluck('username', 'id'))
                    ->default($me->id)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => is_null($state)? $set('id', $me->id): $state),
                Forms\Components\Select::make('my_about')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\Select::make('my_photos')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\Select::make('my_socials')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\Select::make('my_phone')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\Select::make('my_email')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\Select::make('my_address')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0])
            ]);
    }

    public static function table(Table $table): Table
    {
        $booleanEnums = config('constants.boolean_enum_type_1');

        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $userId = Auth::id();
                $query->whereId($userId);
            })
            ->columns([
                Tables\Columns\IconColumn::make('my_about')
                    ->label('About')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->my_about == $booleanEnums[0]? true: false;
                        return $res;
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('gray')
                    ->default(true),
                Tables\Columns\IconColumn::make('my_photos')
                    ->label('Photos')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->my_photos == $booleanEnums[0]? true: false;
                        return $res;
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('gray')
                    ->default(true),
                Tables\Columns\IconColumn::make('my_socials')
                    ->label('Socials')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->my_socials == $booleanEnums[0]? true: false;
                        return $res;
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('gray')
                    ->default(true),
                Tables\Columns\IconColumn::make('my_phone')
                    ->label('Phone')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->my_phone == $booleanEnums[0]? true: false;
                        return $res;
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('gray')
                    ->default(true),
                Tables\Columns\IconColumn::make('my_email')
                    ->label('Email')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->my_phone == $booleanEnums[0]? true: false;
                        return $res;
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('gray')
                    ->default(true),
                Tables\Columns\IconColumn::make('my_address')
                    ->label('Address')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->my_address == $booleanEnums[0]? true: false;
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
            'index' => Pages\ListSettingsUsers::route('/'),
            'create' => Pages\CreateSettingsUser::route('/create'),
            'edit' => Pages\EditSettingsUser::route('/{record}/edit'),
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
