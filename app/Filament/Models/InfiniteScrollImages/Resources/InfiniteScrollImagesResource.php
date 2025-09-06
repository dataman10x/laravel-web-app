<?php

namespace App\Filament\Models\InfiniteScrollImages\Resources;

use App\Filament\Models\InfiniteScrollImages\Resources\InfiniteScrollImagesResource\Pages;
use App\Filament\Models\InfiniteScrollImages\Resources\InfiniteScrollImagesResource\RelationManagers;
use App\Models\InfiniteScrollImages;
use App\Models\SettingsApp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class InfiniteScrollImagesResource extends Resource
{
    protected static ?string $model = InfiniteScrollImages::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['image_scroller']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['image_scroller']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['image_scroller']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['image_scroller']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['image_scroller']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['image_scroller']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['image_scroller']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();

        $rangeEnums = config('constants.range_enum_type_1');
        $widthEnums = config('constants.scroller_width_enum_type_1');
        $maxFileSize = config('constants.max_image_size');
        $scrollerDisk = config('constants.disks.infinite_scroller');
        $defaultImage = config('constants.default_images_paths.no_image');

        $getOrderNumber = self::getEnum($rangeEnums);
        $getWidthSizes = self::getEnum($widthEnums);

        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Image": "Image upload is disabled!";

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
                    ->helperText('Full URL (e.g. https://...)')
                    ->maxLength(255),
                Forms\Components\FileUpload::make('avatar')
                    ->label($label)
                    ->directory("$scrollerDisk")
                    ->default($defaultImage)
                    ->image()
                    ->maxSize($maxFileSize)
                    ->imageEditor()
                    ->disabled(function (string $context) use($adminRoles, $me, $auth) : bool {
                        $res = $auth;
                        if(!$auth) {
                            $res = $me->hasAnyRole($adminRoles);
                        }
                        return !$res;
                    }),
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
        $thumbDisk = config('constants.disks.thumbs');

        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('order_number', 'DESC')->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sub_title')
                    ->label('Sub Title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('summary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('link_url')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('avatar')
                    ->state(function ($record) use($thumbDisk) {
                        return "$thumbDisk/$record->avatar";
                    }),
                Tables\Columns\TextColumn::make('author_id')
                    ->label('Author')
                    ->formatStateUsing(function ($record) {
                        $user = $record->author;
                        $res = $user->fullname??'';
                        return $res;
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('size_width')
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListInfiniteScrollImages::route('/'),
            'create' => Pages\CreateInfiniteScrollImages::route('/create'),
            'edit' => Pages\EditInfiniteScrollImages::route('/{record}/edit'),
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
