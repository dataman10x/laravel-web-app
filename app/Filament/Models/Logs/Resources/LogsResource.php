<?php

namespace App\Filament\Models\Logs\Resources;

use App\Filament\Models\Logs\Resources\LogsResource\Pages;
use App\Filament\Models\Logs\Resources\LogsResource\RelationManagers;
use App\Models\Logs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class LogsResource extends Resource
{
    protected static ?string $model = Logs::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['logs']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['logs']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['logs']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['logs']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['logs']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['logs']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['logs']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();
        $rangeEnums = config('constants.range_enum_type_1');
        $getOrderNumber = self::getEnum($rangeEnums);
        
        return $form
            ->schema([
                Forms\Components\TextInput::make('label')
                    ->maxLength(255)
                    ->required(),
                Forms\Components\Select::make('order_number')
                    ->label('Order')
                    ->helperText('Increasing preference')
                    ->required()
                    ->options($getOrderNumber)
                    ->default($rangeEnums[0]),
                Forms\Components\TextInput::make('summary')
                    ->maxLength(255)
                    ->required(),
                Forms\Components\Select::make('author_id')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options([$me->id => "$me->fullname ($me->username)"])
                    ->default($me->id)
                    ->selectablePlaceholder(false)
                    ->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('order_number', 'DESC')->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->searchable(),
                Tables\Columns\TextColumn::make('author_id')
                    ->label('Author')
                    ->formatStateUsing(function ($record) {
                        $user = $record->author;
                        $res = $user->fullname??'';
                        return $res;
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('id')
                    ->label('Logs')
                    ->formatStateUsing(function ($record) {
                        $getCount = count($record->logs??[]);
                        return $getCount;
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('summary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order_number')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListLogs::route('/'),
            'create' => Pages\CreateLogs::route('/create'),
            'edit' => Pages\EditLogs::route('/{record}/edit'),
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

    protected static function getEnum($enumList)
    {
        $arr = [];

        foreach ($enumList as $key => $value) {
            $arr["$value"] = $value;
        }

        return $arr;
    }
}
