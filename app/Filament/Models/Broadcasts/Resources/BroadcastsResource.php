<?php

namespace App\Filament\Models\Broadcasts\Resources;

use App\Filament\Models\Broadcasts\Resources\BroadcastsResource\Pages;
use App\Filament\Models\Broadcasts\Resources\BroadcastsResource\RelationManagers;
use App\Models\Broadcasts;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Illuminate\Support\Str;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class BroadcastsResource extends Resource
{
    protected static ?string $model = Broadcasts::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['broadcasts']['icon'];

    protected static ?string $slug = FILAMENT_NAV['broadcasts']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['broadcasts']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['broadcasts']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['broadcasts']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['broadcasts']['sort'];

    public static function form(Form $form): Form
    {
        $broadcastsEnums = config('constants.broadcasts_enum_type_1');
        $broadcastsTypes = config('constants.broadcasts_types_1');
        $me = Auth::user();

        $getOptions = self::showLabel();

        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->required()
                    ->options($getOptions)
                    ->native(false)
                    ->allowHtml()
                    ->default($broadcastsEnums[0])
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state) use($broadcastsTypes)  {
                        $icon = $broadcastsTypes[$state];
                        $set('icon', $icon);
                        $set('whitelist', null);
                        $set('blacklist', null);
                    }),
                Forms\Components\Select::make('user_id')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options(User::whereId($me->id)->pluck('username', 'id'))
                    ->default($me->id)
                    ->selectablePlaceholder(false),
                Forms\Components\TextInput::make('icon')
                    ->columnSpanFull()
                    ->label('Auto set by Type')
                    ->readonly(),
                Forms\Components\TextInput::make('title')
                    ->columnSpanFull()
                    ->maxLength(200),
                Forms\Components\Textarea::make('broadcast')
                    ->columnSpanFull()
                    ->required()
                    ->maxLength(1000),
                Forms\Components\Select::make('whitelist')
                    ->helperText("Add Users as only Recievers")
                    ->multiple()
                    ->options(User::where('id','<>',$me->id)->pluck('username', 'id'))
                    ->default(null),
                Forms\Components\Select::make('blacklist')
                    ->helperText("Exclude Users from Recievers")
                    ->multiple()
                    ->options(User::where('id','<>',$me->id)->pluck('username', 'id'))
                    ->default(null),
                Forms\Components\DateTimePicker::make('start_at'),
                Forms\Components\DateTimePicker::make('end_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $broadcastsTypes = config('constants.broadcasts_types_1');

        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->formatStateUsing(function ($record) use($broadcastsTypes) {
                        $type = $record->type;
                        $name = array_search($type, $broadcastsTypes);
                        $svg = svg($broadcastsTypes[$type])->toHtml();
                        $res = "<span class='h-8 w-8'>$svg</span> $name";
                        return new HtmlString($res??$type);
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('broadcast')
                    ->searchable(),
                Tables\Columns\TextColumn::make('id')
                    ->label('Author')
                    ->formatStateUsing(function ($record) {
                        $user = $record->author;
                        $res = $user->fullname??'';
                        return $res;
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_at')
                    ->dateTime()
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
            'index' => Pages\ListBroadcasts::route('/'),
            'create' => Pages\CreateBroadcasts::route('/create'),
            'edit' => Pages\EditBroadcasts::route('/{record}/edit'),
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

    protected static function showLabel()
    {
        $broadcastsTypes = config('constants.broadcasts_types_1');
        $broadcastsEnums = config('constants.broadcasts_enum_type_1');

        $arr = [];
        $counter = 0;
        
        foreach ($broadcastsTypes as $key => $icon) {
            $type = $broadcastsEnums[$counter];
            $svg = svg($icon)->toHtml();
            $res = "<span class='flex'><span class='h-6 w-6 pe-2 cursor-pointer'>$svg</span> $type</span>";
            $arr["$type"] = $res;
            $counter++;
        }
        return $arr;
    }
}
