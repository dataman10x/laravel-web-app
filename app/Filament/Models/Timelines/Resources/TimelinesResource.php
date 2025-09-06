<?php

namespace App\Filament\Models\Timelines\Resources;

use App\Filament\Models\Timelines\Resources\TimelinesResource\Pages;
use App\Filament\Models\Timelines\Resources\TimelinesResource\RelationManagers;
use App\Models\SettingsApp;
use App\Models\Timelines;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class TimelinesResource extends Resource
{
    protected static ?string $model = Timelines::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['timelines']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['timelines']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['timelines']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['timelines']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['timelines']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['timelines']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['timelines']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();

        $rangeEnums = config('constants.range_enum_type_1');
        $getOrderNumber = self::getEnum($rangeEnums);

        $timelinesDisk = config('constants.disks.timelines');
        $defaultImage = config('constants.default_images_paths.timeline_avatar');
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
                Forms\Components\TextInput::make('error')
                    // ->columnSpan(2)
                    ->columnSpanFull()
                    ->disabled()
                    ->extraInputAttributes(['class'=>'shadow-sm border border-gray-300 bg-danger'])
                    ->hidden(fn (?string $state) => $state == ''? true: false),
                Forms\Components\TextInput::make('label')
                    ->label('Type Name')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state) {
                        $slug = Str::slug($state);
                        $getData = Timelines::where('slug', $slug)->first();
                        if(!is_null($getData)) {
                            $set('error', "$slug already exist as a Timeline. You may edit instead");
                            $set('slug', null);
                        }
                        else {
                            $set('slug', $slug);
                        }
                    })
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('summary')
                    ->required()
                    ->maxLength(490)
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('timeline_avatar')
                    ->label($label)
                    ->directory(function(Get $get) use ($timelinesDisk) {
                        $slugPath = $get('slug');
                        return "$timelinesDisk/$slugPath";
                    })
                    ->default($defaultImage)
                    ->image()
                    ->imageEditor()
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
                    ->default($rangeEnums[0]),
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
                Tables\Columns\TextColumn::make('label')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('timeline_avatar')
                    ->state(function ($record) use($thumbDisk) {
                        return "$thumbDisk/$record->timeline_avatar";
                    }),
                Tables\Columns\TextColumn::make('id')
                    ->label('Records')
                    ->formatStateUsing(function ($record) {
                        $getRecords = $record->records;
                        $res = count($getRecords??[]);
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
                Tables\Columns\TextColumn::make('summary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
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
            'index' => Pages\ListTimelines::route('/'),
            'create' => Pages\CreateTimelines::route('/create'),
            'edit' => Pages\EditTimelines::route('/{record}/edit'),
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
