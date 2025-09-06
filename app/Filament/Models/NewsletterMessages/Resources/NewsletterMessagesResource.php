<?php

namespace App\Filament\Models\NewsletterMessages\Resources;

use App\Filament\Models\NewsletterMessages\Resources\NewsletterMessagesResource\Pages;
use App\Filament\Models\NewsletterMessages\Resources\NewsletterMessagesResource\RelationManagers;
use App\Models\NewsletterMessages;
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

class NewsletterMessagesResource extends Resource
{
    protected static ?string $model = NewsletterMessages::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['newsletter_messages']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['newsletter_messages']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['newsletter_messages']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['newsletter_messages']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['newsletter_messages']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['newsletter_messages']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['newsletter_messages']['sort'];

    public static function form(Form $form): Form
    {
        $diskAttachments = config('constants.disks.newsletters');
        $maxUpload = config('constants.max_newsletter_upload');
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
                    ->maxLength(255),
                Forms\Components\Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('files')
                    ->label($label)
                    ->storeFileNamesIn('files_orig')
                    ->directory($diskAttachments)
                    ->multiple()
                    ->reorderable()
                    ->maxFiles($maxUpload)
                    ->panelLayout('grid')
                    ->required()
                    ->disabled(function (string $context) use($adminRoles, $me, $auth) : bool {
                        $res = $auth;
                        if(!$auth) {
                            $res = $me->hasAnyRole($adminRoles);
                        }
                        return !$res;
                    }),
                Forms\Components\Select::make('user_id')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options([$me->id => "$me->fullname ($me->username)"])
                    ->default($me->id)
                    ->selectablePlaceholder(false)
                    ->required(),
                Forms\Components\DateTimePicker::make('schedule_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject')
                    ->formatStateUsing(function ($record) {
                        $label = $record->subject;
                        $id = $record->id;
                        return "$label (ID: $id)";
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('files')
                    ->formatStateUsing(function ($record) {
                        $count = count($record->files??[]);
                        return $count > 0? $count: '-n/a-';
                    }),
                Tables\Columns\TextColumn::make('user.id')
                    ->label('Author')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname;
                        $username = $user->username;
                        return "$name ($username)";
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('schedule_at')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListNewsletterMessages::route('/'),
            'create' => Pages\CreateNewsletterMessages::route('/create'),
            'edit' => Pages\EditNewsletterMessages::route('/{record}/edit'),
        ];
    }
}
