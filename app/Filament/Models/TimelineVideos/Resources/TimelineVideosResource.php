<?php

namespace App\Filament\Models\TimelineVideos\Resources;

use App\Filament\Models\TimelineVideos\Resources\TimelineVideosResource\Pages;
use App\Filament\Models\TimelineVideos\Resources\TimelineVideosResource\RelationManagers;
use App\Models\SettingsApp;
use App\Models\TimelineRecords;
use App\Models\TimelineVideos;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class TimelineVideosResource extends Resource
{
    protected static ?string $model = TimelineVideos::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['timeline_videos']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['timeline_videos']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['timeline_videos']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['timeline_videos']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['timeline_videos']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['timeline_videos']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['timeline_videos']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();

        $rangeEnums = config('constants.range_enum_type_1');
        $fileTypes = config('constants.file_mimetypes.video');
        $maxFileSize = config('constants.max_video_size');
        $getOrderNumber = self::getEnum($rangeEnums);

        $recordsDisk = config('constants.disks.records');
        $maxUpload = config('constants.max_timeline_video_upload');
        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Video (max. $maxUpload)": "Video upload is disabled!";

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
                    ->maxLength(255),
                Forms\Components\FileUpload::make('video')
                    ->label($label)
                    ->previewable()
                    ->storeFileNamesIn('video_orig')
                    ->directory(function(Get $get) use ($recordsDisk) {
                        $id = $get('record_id');
                        $getRecord = TimelineRecords::find($id);
                        return "$recordsDisk/$getRecord->slug";
                    })
                    ->multiple()
                    ->reorderable()
                    ->maxFiles($maxUpload)
                    ->maxSize($maxFileSize)
                    ->panelLayout('grid')
                    ->acceptedFileTypes($fileTypes)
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
                    ->helperText('0 has highest preference')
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
                Tables\Columns\TextColumn::make('video')
                    ->label('Videos')
                    ->formatStateUsing(function ($record) {
                        $res = count($record->video??[]);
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
            'index' => Pages\ListTimelineVideos::route('/'),
            'create' => Pages\CreateTimelineVideos::route('/create'),
            'edit' => Pages\EditTimelineVideos::route('/{record}/edit'),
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
