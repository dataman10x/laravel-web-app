<?php

namespace App\Filament\Models\DirectMessages\Resources;

use App\Filament\Models\DirectMessages\Resources\DirectMessagesResource\Pages;
use App\Filament\Models\DirectMessages\Resources\DirectMessagesResource\RelationManagers;
use App\Models\DirectMessages;
use App\Models\SettingsApp;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class DirectMessagesResource extends Resource
{
    protected static ?string $model = DirectMessages::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['direct_messages']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['direct_messages']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['direct_messages']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['direct_messages']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['direct_messages']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['direct_messages']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['direct_messages']['sort'];

    public static function form(Form $form): Form
    {
        $diskMessenger = config('constants.disks.messenger');
        $maxUpload = config('constants.max_mail_upload');
        $me = Auth::user();
        
        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Upload max. $maxUpload images": "Image upload is disabled!";

        return $form
            ->schema([
                Forms\Components\TextInput::make('subject')
                    ->required()
                    ->maxLength(255)
                    ->disabled(),
                Forms\Components\Textarea::make('message')
                    ->required()
                    ->columnSpanFull()
                    ->disabled(),
                Forms\Components\TextInput::make('owner_id')
                    ->label('From')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname;
                        $username = $user->username;
                        return "$name ($username)";
                    })
                    ->disabled(),
                Forms\Components\TextInput::make('target_id')
                    ->label('To')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname;
                        $username = $user->username;
                        return "$name ($username)";
                    })
                    ->disabled(),
                Forms\Components\FileUpload::make('images')
                    ->label($label)
                    ->image()
                    // ->storeFileNamesIn('images_orig')
                    // ->directory($diskMessenger)
                    ->multiple()
                    // ->reorderable()
                    // ->maxFiles($maxUpload)
                    // ->panelLayout('grid')
                    ->downloadable()
                    ->required()
                    ->disabled(),
                Forms\Components\Select::make('images_orig')
                    ->label('Orig. Image Name')
                    ->helperText("Images names as uploaded")
                    ->options(function ($record, $state) use($diskMessenger) {
                        $file = $record->images;
                        $orig = $record->images_orig;
                        $res = [];
                        if(count($orig??[])) {
                            foreach ($orig as $key => $val) {
                                $f = str_replace("$diskMessenger/", '', $file[$key]??'');
                                $ref = substr($f, 0, 5);
                                $getname = str_replace("$diskMessenger/", '', $val);
                                $res[$key] = "$getname - $ref";
                            }
                        }
                        return $res;
                    })
                    ->default([])
                    ->selectablePlaceholder(false),
                Forms\Components\FileUpload::make('files')
                    ->label($label)
                    ->storeFileNamesIn('files_orig')
                    ->directory($diskMessenger)
                    ->multiple()
                    ->reorderable()
                    ->maxFiles($maxUpload)
                    // ->panelLayout('grid')
                    ->downloadable()
                    ->required()
                    ->disabled(),
                Forms\Components\Select::make('files_orig')
                    ->label('Orig. File Name')
                    ->helperText("File names as uploaded")
                    ->options(function ($record, $state) use($diskMessenger) {
                        $file = $record->files;
                        $orig = $record->files_orig;
                        $res = [];
                        if(count($orig??[])) {
                            foreach ($orig as $key => $val) {
                                $f = str_replace("$diskMessenger/", '', $file[$key]??'');
                                $ref = substr($f, 0, 5);
                                $getname = str_replace("$diskMessenger/", '', $val);
                                $res[$key] = "$getname - $ref";
                            }
                        }
                        return $res;
                    })
                    ->default([])
                    ->selectablePlaceholder(false),
                Forms\Components\DateTimePicker::make('read_at')
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $ownerUser = Auth::user();
        $getRoles = config('constants.roles');
        $superAdminId = config('constants.superadmin_id');
        $adminRoles = [
            $getRoles['superadmin']
        ];

        return $table
            ->modifyQueryUsing(function (Builder $query) use($ownerUser) {
                $query->where('owner_id', $ownerUser->id)
                    ->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('subject')
                    ->searchable(),
                Tables\Columns\TextColumn::make('owner_id')
                    ->label('From')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname;
                        $username = $user->username;
                        return "$name ($username)";
                    })
                    ->sortable()
                    ->visible(function () use($adminRoles, $ownerUser) : bool {
                        $res = $ownerUser->hasAnyRole($adminRoles);
                        return $res;
                    }),
                Tables\Columns\TextColumn::make('target_id')
                    ->label('To')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname;
                        $username = $user->username;
                        return "$name ($username)";
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('target_id')
                    ->label('Replies')
                    ->formatStateUsing(function ($record) {
                        $replies = $record->replies;
                        return count($replies??[]);
                    }),
                Tables\Columns\TextColumn::make('read_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('images')
                    ->formatStateUsing(function ($record) {
                        $count = count($record->images??[]);
                        return $count > 0? $count: '-n/a-';
                    }),
                Tables\Columns\TextColumn::make('files')
                    ->formatStateUsing(function ($record) {
                        $count = count($record->files??[]);
                        return $count > 0? $count: '-n/a-';
                    }),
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
            'index' => Pages\ListDirectMessages::route('/'),
            'create' => Pages\CreateDirectMessages::route('/create'),
            'edit' => Pages\EditDirectMessages::route('/{record}/edit'),
        ];
    }
}
