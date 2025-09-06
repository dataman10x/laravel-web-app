<?php

namespace App\Filament\Models\LogRecords\Resources;

use App\Filament\Models\LogRecords\Resources\LogRecordsResource\Pages;
use App\Filament\Models\LogRecords\Resources\LogRecordsResource\RelationManagers;
use App\Models\LogRecords;
use App\Models\Logs;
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

class LogRecordsResource extends Resource
{
    protected static ?string $model = LogRecords::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['log_records']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['log_records']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['log_records']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['log_records']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['log_records']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['log_records']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['log_records']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();

        $getOptions = self::getOptions();

        $diskLog = config('constants.disks.logs');
        $logTypes = config('constants.logs_types_1');
        $logEnums = config('constants.logs_enum_type_1');
        
        $attachmentDirectory = $form->model->attachments_directory ?? $diskLog;

        return $form
            ->schema([
                Forms\Components\TextInput::make('error')
                    // ->columnSpan(2)
                    ->columnSpanFull()
                    ->disabled()
                    ->extraInputAttributes(['class'=>'shadow-sm border border-gray-300 bg-danger'])
                    ->hidden(fn (?string $state) => $state == ''? true: false),
                Forms\Components\Select::make('log_id')
                    ->label('Log Type')
                    ->options(function () {
                        return Logs::pluck('label', 'id');
                    })
                    ->preload()
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('label')
                    ->label('Title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state) {
                        $slug = Str::slug($state);
                        $getData = LogRecords::where('slug', $slug)->first();
                        if(!is_null($getData)) {
                            $set('error', "$slug already exist as a Log. You may edit instead");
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
                Forms\Components\Select::make('type')
                    ->label('Icon')
                    ->required()
                    ->options($getOptions)
                    ->native(false)
                    ->allowHtml()
                    ->default($logEnums[0])
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state) use($logTypes)  {
                        $icon = $logTypes[$state];
                        $set('icon', $icon);
                    }),
                Forms\Components\Textarea::make('summary')
                    ->maxLength(500)
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('record')
                    ->required()
                    ->columnSpanFull()
                    ->extraInputAttributes(['class'=>'min-h-90'])
                    ->fileAttachmentsDirectory(function(Get $get) use ($attachmentDirectory) {
                        $slugPath = $get('slug');
                        return "$attachmentDirectory/$slugPath";
                    }),
                Forms\Components\DateTimePicker::make('record_at')
                    ->helperText('Leave empty to asset present time'),
                Forms\Components\Select::make('author_id')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options([$me->id => "$me->fullname ($me->username)"])
                    ->default($me->id)
                    ->selectablePlaceholder(false)
                    ->required(),
                Forms\Components\TextInput::make('icon')
                    ->label('Auto set by Type')
                    ->readonly()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('log_id')
                    ->label('Log Type')
                    ->formatStateUsing(function ($record) {
                        $getRecord = $record->log;
                        $name = $getRecord->label;
                        return $name;
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->searchable(),
                Tables\Columns\TextColumn::make('author.id')
                    ->numeric()
                    ->sortable(),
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
            'index' => Pages\ListLogRecords::route('/'),
            'create' => Pages\CreateLogRecords::route('/create'),
            'edit' => Pages\EditLogRecords::route('/{record}/edit'),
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
        $timelineTypes = config('constants.logs_types_1');
        $timelineEnums = config('constants.logs_enum_type_1');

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
