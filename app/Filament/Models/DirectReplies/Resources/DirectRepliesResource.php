<?php

namespace App\Filament\Models\DirectReplies\Resources;

use App\Filament\Models\DirectReplies\Resources\DirectRepliesResource\Pages;
use App\Filament\Models\DirectReplies\Resources\DirectRepliesResource\RelationManagers;
use App\Models\DirectMessages;
use App\Models\DirectReplies;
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

class DirectRepliesResource extends Resource
{
    protected static ?string $model = DirectReplies::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['direct_replies']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['direct_replies']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['direct_replies']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['direct_replies']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['direct_replies']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['direct_replies']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['direct_replies']['sort'];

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
                Forms\Components\Select::make('message_id')
                    ->options(DirectMessages::pluck('subject', 'id'))
                    ->required()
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
                Forms\Components\FileUpload::make('images')
                    ->label($label)
                    ->image()
                    ->storeFileNamesIn('images_orig')
                    ->directory($diskMessenger)
                    ->multiple()
                    ->reorderable()
                    ->maxFiles($maxUpload)
                    // ->panelLayout('grid')
                    ->downloadable()
                    ->required()
                    ->disabled(),
                Forms\Components\Select::make('images_orig')
                    ->label('Orig. Image Name')
                    ->helperText("Images names as uploaded")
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
        
        return $table
            ->modifyQueryUsing(function (Builder $query) use($ownerUser) {
                $query->where('owner_id', $ownerUser->id)
                    ->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('message_id')
                    ->formatStateUsing(function ($state) {
                        $message = DirectMessages::find($state);
                        $subject = $message->subject;
                        $max = 10;
                        $formatted = substr($subject, 0, $max);
                        $suffix = strlen($subject) > $max? '...':'';
                        return "$formatted $suffix (ID: $state)";
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('owner_id')
                    ->label('From')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname;
                        $username = $user->username;
                        return "$name ($username)";
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('message')
                    ->label('Reply')
                    ->formatStateUsing(function ($state) {
                        $max = 20;
                        $formatted = substr($state, 0, $max);
                        $suffix = strlen($state) > $max? '...':'';
                        return "$formatted $suffix";
                    })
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
                Tables\Columns\TextColumn::make('read_at')
                    ->dateTime()
                    ->sortable()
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
            'index' => Pages\ListDirectReplies::route('/'),
            'create' => Pages\CreateDirectReplies::route('/create'),
            'edit' => Pages\EditDirectReplies::route('/{record}/edit'),
        ];
    }
}
