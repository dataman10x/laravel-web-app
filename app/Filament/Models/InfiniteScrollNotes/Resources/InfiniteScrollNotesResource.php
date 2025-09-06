<?php

namespace App\Filament\Models\InfiniteScrollNotes\Resources;

use App\Filament\Models\InfiniteScrollNotes\Resources\InfiniteScrollNotesResource\Pages;
use App\Filament\Models\InfiniteScrollNotes\Resources\InfiniteScrollNotesResource\RelationManagers;
use App\Models\InfiniteScrollNotes;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class InfiniteScrollNotesResource extends Resource
{
    protected static ?string $model = InfiniteScrollNotes::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['note_scroller']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['note_scroller']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['note_scroller']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['note_scroller']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['note_scroller']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['note_scroller']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['note_scroller']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();

        $rangeEnums = config('constants.range_enum_type_1');
        $widthEnums = config('constants.scroller_width_enum_type_2');
        $directionEnums = config('constants.gradient_direction_enum_type_1');
        $directionList = config('constants.gradient_directions');

        $getOrderNumber = self::getEnum($rangeEnums);
        $getWidthSizes = self::getEnum($widthEnums);
        $getDirections = self::getEnum($directionEnums);

        $regexColorRgba = '/^rgba\((\d{1,3}),\s*(\d{1,3}),\s*(\d{1,3}),\s*(\d*(?:\.\d+)?)\)$/';
        $regexColorRgb = '/^rgb\((\d{1,3}),\s*(\d{1,3}),\s*(\d{1,3})\)$/';
        $regexColorHsl = '/^hsl\(\s*(\d+)\s*,\s*(\d*(?:\.\d+)?%)\s*,\s*(\d*(?:\.\d+)?%)\)$/';
        $regexColorHex = '/^#([a-f0-9]{6}|[a-f0-9]{3})\b$/';

        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->maxLength(255),
                Forms\Components\TextInput::make('sub_title')
                    ->label('Sub Title')
                    ->maxLength(255),
                Forms\Components\TextInput::make('summary')
                    ->maxLength(255),
                Forms\Components\TextInput::make('link_url')
                    ->label('Link URL')
                    ->helperText('Full URL (e.g. https://...)')
                    ->maxLength(255),
                Forms\Components\TextInput::make('link_label')
                    ->label('Link Label')
                    ->helperText('How this link will be shown')
                    ->default('view more')
                    ->maxLength(255),
                Forms\Components\ColorPicker::make('text_color')
                    ->label('Text color')
                    ->helperText('Ensure good contrast with background colors chosen')
                    ->rgba()
                    ->regex($regexColorRgba),
                Forms\Components\ColorPicker::make('from_rgba')
                    ->label('Background Start Color')
                    ->helperText('Gradient flows from this Color')
                    ->rgba()
                    ->regex($regexColorRgba),
                Forms\Components\ColorPicker::make('to_rgba')
                    ->label('Background End Color')
                    ->helperText('Gradient ends as this Color')
                    ->rgba()
                    ->regex($regexColorRgba),
                Forms\Components\Select::make('direction')
                    ->label('Gradient direction')
                    ->options($getDirections)
                    ->default($directionEnums[0]),
                Forms\Components\Select::make('size_width')
                    ->label('Width Size')
                    ->helperText('Keep same selection for uniformity')
                    ->options($getWidthSizes)
                    ->default($widthEnums[0]),
                Forms\Components\Select::make('order_number')
                    ->label('Order')
                    ->helperText('Increasing preference')
                    ->required()
                    ->options($getOrderNumber)
                    ->default($rangeEnums[0]),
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
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sub_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('summary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('author_id')
                    ->label('Author')
                    ->formatStateUsing(function ($record) {
                        $user = $record->author;
                        $res = $user->fullname??'';
                        return $res;
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('link_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('link_label')
                    ->searchable(),
                Tables\Columns\ColorColumn::make('text_color')
                    ->searchable(),
                Tables\Columns\ColorColumn::make('from_rgba')
                    ->label('Bg from')
                    ->searchable(),
                Tables\Columns\ColorColumn::make('to_rgba')
                    ->label('Bg to')
                    ->searchable(),
                Tables\Columns\TextColumn::make('direction'),
                Tables\Columns\TextColumn::make('size_width'),
                Tables\Columns\TextColumn::make('order_number'),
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
            'index' => Pages\ListInfiniteScrollNotes::route('/'),
            'create' => Pages\CreateInfiniteScrollNotes::route('/create'),
            'edit' => Pages\EditInfiniteScrollNotes::route('/{record}/edit'),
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

    protected static function getSlider($enumList, $valList)
    {
        $arr = [];

        foreach ($enumList as $key => $value) {
            $getKey = $valList[$value]??'transparent';
            $arr["$getKey"] = $value;
        }

        return $arr;
    }
}
