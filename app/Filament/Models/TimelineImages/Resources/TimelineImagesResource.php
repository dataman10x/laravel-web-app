<?php

namespace App\Filament\Models\TimelineImages\Resources;

use App\Filament\Models\TimelineImages\Resources\TimelineImagesResource\Pages;
use App\Filament\Models\TimelineImages\Resources\TimelineImagesResource\RelationManagers;
use App\Models\SettingsApp;
use App\Models\TimelineImages;
use App\Models\TimelineRecords;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class TimelineImagesResource extends Resource
{
    protected static ?string $model = TimelineImages::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['timeline_images']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['timeline_images']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['timeline_images']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['timeline_images']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['timeline_images']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['timeline_images']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['timeline_images']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();

        $rangeEnums = config('constants.range_enum_type_1');
        $maxFileSize = config('constants.max_image_size');
        $getOrderNumber = self::getEnum($rangeEnums);

        $recordsDisk = config('constants.disks.records');
        $maxUpload = config('constants.max_timeline_image_upload');
        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Image (max. $maxUpload)": "Image upload is disabled!";

        return $form
            ->schema([
                Forms\Components\Select::make('record_id')
                    ->label('Record Type')
                    ->options(function () {
                        return TimelineRecords::pluck('label', 'id');
                    })
                    ->preload()
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('label')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('image')
                    ->label($label)
                    ->image()
                    ->storeFileNamesIn('image_orig')
                    ->directory(function(Get $get) use ($recordsDisk) {
                        $id = $get('record_id');
                        $getRecord = TimelineRecords::find($id);
                        return "$recordsDisk/$getRecord->slug";
                    })
                    ->imageEditor()
                    ->multiple()
                    ->reorderable()
                    ->maxFiles($maxUpload)
                    ->maxSize($maxFileSize)
                    ->panelLayout('grid')
                    ->required()
                    ->disabled(function (string $context) use($adminRoles, $me, $auth) : bool {
                        $res = $auth;
                        if(!$auth) {
                            $res = $me->hasAnyRole($adminRoles);
                        }
                        return !$res;
                    }),
                Forms\Components\Select::make('author_id')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options([$me->id => "$me->fullname ($me->username)"])
                    ->default($me->id)
                    ->selectablePlaceholder(false)
                    ->required(),
                Forms\Components\Select::make('order_number')
                    ->label('Order')
                    ->helperText('Increasing preference')
                    ->required()
                    ->options($getOrderNumber)
                    ->default($rangeEnums[0])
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
                Tables\Columns\TextColumn::make('record_id')
                    ->label('Timeline')
                    ->formatStateUsing(function ($record) {
                        $getRecord = $record->record;
                        $name = $getRecord->label;
                        return $name;
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->searchable(),
                Tables\Columns\TextColumn::make('image')
                    ->label('Images')
                    ->formatStateUsing(function ($record) {
                        $res = count($record->image??[]);
                        return $res;
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('author_id')
                    ->label('Author')
                    ->formatStateUsing(function ($record) {
                        $user = $record->author;
                        $res = $user->fullname??'';
                        return $res;
                    })
                    ->sortable(),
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
            'index' => Pages\ListTimelineImages::route('/'),
            'create' => Pages\CreateTimelineImages::route('/create'),
            'edit' => Pages\EditTimelineImages::route('/{record}/edit'),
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
