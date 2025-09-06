<?php

namespace App\Filament\Models\ContactForm\Resources;

use App\Filament\Models\ContactForm\Resources\ContactFormResource\Pages;
use App\Filament\Models\ContactForm\Resources\ContactFormResource\RelationManagers;
use App\Models\ContactForm;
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

class ContactFormResource extends Resource
{
    protected static ?string $model = ContactForm::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['contact_form']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['contact_form']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['contact_form']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['contact_form']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['contact_form']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['contact_form']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['contact_form']['sort'];

    public static function form(Form $form): Form
    {
        $diskAttachments = config('constants.disks.attachments');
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
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->disabled(),
                Forms\Components\TextInput::make('subject')
                    ->required()
                    ->maxLength(255)
                    ->disabled(),
                Forms\Components\Textarea::make('message')
                    ->required()
                    ->maxLength(2000)
                    ->disabled(),
                Forms\Components\FileUpload::make('files')
                    ->label($label)
                    ->storeFileNamesIn('files_orig')
                    ->directory($diskAttachments)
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
                    ->options(function ($record, $state) use($diskAttachments) {
                        $file = $record->files;
                        $orig = $record->files_orig;
                        $res = [];
                        if(count($orig??[])) {
                            foreach ($orig as $key => $val) {
                                $f = str_replace("$diskAttachments/", '', $file[$key]??'');
                                $ref = substr($f, 0, 5);
                                $getname = str_replace("$diskAttachments/", '', $val);
                                $res[$key] = "$getname - $ref";
                            }
                        }
                        return $res;
                    })
                    ->default([])
                    ->selectablePlaceholder(false),
                Forms\Components\TextInput::make('user_id')
                    ->label('User')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname??'Guest';
                        $username = $user->username??'';
                        return "$name ($username)";
                    })
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject')
                    ->searchable(),
                Tables\Columns\TextColumn::make('files')
                    ->formatStateUsing(function ($record) {
                        $count = count($record->files??[]);
                        return $count > 0? $count: '-n/a-';
                    }),
                Tables\Columns\TextColumn::make('message')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.id')
                    ->label('User')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname??'Guest';
                        $username = $user->username??'';
                        return "$name ($username)";
                    })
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
            'index' => Pages\ListContactForms::route('/'),
            'create' => Pages\CreateContactForm::route('/create'),
            'edit' => Pages\EditContactForm::route('/{record}/edit'),
        ];
    }
}
