<?php

namespace App\Filament\Models\TimelineRecords\Resources;

use App\Filament\Models\TimelineRecords\Resources\TimelineRecordsResource\Pages;
use App\Filament\Models\TimelineRecords\Resources\TimelineRecordsResource\RelationManagers;
use App\Models\SettingsApp;
use App\Models\TimelineRecords;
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
use Illuminate\Support\HtmlString;

class TimelineRecordsResource extends Resource
{
    protected static ?string $model = TimelineRecords::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['timeline_records']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['timeline_records']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['timeline_records']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['timeline_records']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['timeline_records']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['timeline_records']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['timeline_records']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();

        $getOptions = self::getOptions();

        $timelineTypes = config('constants.timeline_types_1');
        $timelineEnums = config('constants.timeline_enum_type_1');
        $recordsDisk = config('constants.disks.records');
        $defaultImage = config('constants.default_images_paths.record_avatar');
        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $attachmentDirectory = $form->model->attachments_directory ?? $recordsDisk;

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
                        $getData = TimelineRecords::where('slug', $slug)->first();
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
                Forms\Components\RichEditor::make('detail')
                    ->required()
                    ->columnSpanFull()
                    ->extraInputAttributes(['class'=>'min-h-90'])
                    ->fileAttachmentsDirectory(function(Get $get) use ($attachmentDirectory) {
                        $slugPath = $get('slug');
                        return "$attachmentDirectory/$slugPath";
                    }),
                Forms\Components\FileUpload::make('record_avatar')
                    ->label($label)
                    ->directory(function(Get $get) use ($recordsDisk) {
                        $slugPath = $get('slug');
                        return "$recordsDisk/$slugPath";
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
                Forms\Components\Select::make('timeline_id')
                    ->label('Timeline Type')
                    ->options(function () {
                        return Timelines::pluck('label', 'id');
                    })
                    ->preload()
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('type')
                    ->label('Icon')
                    ->required()
                    ->options($getOptions)
                    ->native(false)
                    ->allowHtml()
                    ->default($timelineEnums[0])
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state) use($timelineTypes)  {
                        $icon = $timelineTypes[$state];
                        $set('icon', $icon);
                    }),
                Forms\Components\Select::make('author_id')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options([$me->id => "$me->fullname ($me->username)"])
                    ->default($me->id)
                    ->selectablePlaceholder(false)
                    ->required(),
                Forms\Components\TextInput::make('icon')
                    ->label('Auto set by Type')
                    ->readonly(),
                Forms\Components\DateTimePicker::make('record_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $timelineTypes = config('constants.timeline_types_1');
        $thumbDisk = config('constants.disks.thumbs');

        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->formatStateUsing(function ($record) use($timelineTypes) {
                        $type = $record->type;
                        $name = array_search($type, $timelineTypes);
                        $svg = svg($timelineTypes[$type])->toHtml();
                        $res = "<span class='h-8 w-8'>$svg</span> $name";
                        return new HtmlString($res??$type);
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->searchable(),
                Tables\Columns\TextColumn::make('timeline_id')
                    ->label('Timeline')
                    ->formatStateUsing(function ($record) {
                        $timeline = $record->timeline;
                        $name = $timeline->label;
                        return $name;
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('id')
                    ->label('Media')
                    ->formatStateUsing(function ($record) {
                        $images = count($record->images??[]);
                        $audios = count($record->audios??[]);
                        $videos = count($record->videos??[]);
                        $res = "images: $images, audios: $audios, videos: $videos";
                        return $res;
                    }),
                Tables\Columns\ImageColumn::make('record_avatar')
                    ->state(function ($record) use($thumbDisk) {
                        return "$thumbDisk/$record->record_avatar";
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
                Tables\Columns\TextColumn::make('record_at')
                    ->dateTime()
                    ->sortable()
                    ->formatStateUsing(function ($record) {
                        $timeAgo = $record->created_at->diffForHumans();
                        return $timeAgo;
                    }),
                Tables\Columns\TextColumn::make('summary')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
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
            'index' => Pages\ListTimelineRecords::route('/'),
            'create' => Pages\CreateTimelineRecords::route('/create'),
            'edit' => Pages\EditTimelineRecords::route('/{record}/edit'),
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

    protected static function getOptions()
    {
        $timelineTypes = config('constants.timeline_types_1');
        $timelineEnums = config('constants.timeline_enum_type_1');

        $arr = [];
        $counter = 0;
        
        foreach ($timelineTypes as $key => $icon) {
            $type = $timelineEnums[$counter];
            $res = "<span class='flex'>$type</span>";
            if(!is_null($icon)) {
                $svg = svg($icon)->toHtml();
                $res = "<span class='flex'><span class='h-6 w-6 pe-2 cursor-pointer'>$svg</span> $type</span>";
            }
            $arr["$type"] = $res;
            $counter++;
        }
        return $arr;
    }
}
