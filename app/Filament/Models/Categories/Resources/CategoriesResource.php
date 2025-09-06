<?php

namespace App\Filament\Models\Categories\Resources;

use App\Filament\Models\Categories\Resources\CategoriesResource\Pages;
use App\Filament\Models\Categories\Resources\CategoriesResource\RelationManagers;
use App\Models\Categories;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoriesResource extends Resource
{
    protected static ?string $model = Categories::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['categories']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['categories']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['categories']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['categories']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['categories']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['categories']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['categories']['sort'];

    public static function form(Form $form): Form
    {
        $rangeEnums = config('constants.range_enum_type_1');
        $getCategories = Categories::all()->pluck('name', 'id');
        $getOrderNumber = self::getOrderNumber();

        return $form
            ->schema([
                Forms\Components\TextInput::make('error')
                ->columnSpanFull()
                ->disabled()
                ->extraInputAttributes(['class'=>'shadow-sm border border-gray-300 bg-danger'])
                ->hidden(fn (?string $state) => $state == ''? true: false),
                Forms\Components\Select::make('parent_id')
                    ->label('Parent')
                    ->options($getCategories),
                Forms\Components\Select::make('order')
                    ->helperText('0 has highest preference')
                    ->required()
                    ->options($getOrderNumber)
                    ->default($rangeEnums[0]),
                Forms\Components\TextInput::make('name')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state)  {
                        $slug = Str::slug($state);
                        $getCat = Categories::where('slug', $slug)->first();
                        if(!is_null($getCat)) {
                            $set('error', "$slug already exist as a page. You may edit instead");
                            $set('slug', null);
                        }
                        else {
                            $set('slug', $slug);
                        }
                    })
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('parent_id')
                    ->label('Parent')
                    ->formatStateUsing(function ($record) {
                        $parent = $record->parentCategory()??null;
                        return $parent->name??'';
                    })
                    ->sortable(),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategories::route('/create'),
            'edit' => Pages\EditCategories::route('/{record}/edit'),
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
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin'],
            $getRoles['manager'],
            $getRoles['editor'],
            $getRoles['registered']
        ];
        return $ownerUser->hasAnyRole([$getRoles['superadmin'], $getRoles['admin']]);
    }

    protected static function getOrderNumber()
    {        
        $rangeEnums = config('constants.range_enum_type_1');
        $counter = 0;
        $arr = [];

        foreach ($rangeEnums as $key => $value) {
            $arr["$value"] = $value;
        }

        return $arr;
    }
}
