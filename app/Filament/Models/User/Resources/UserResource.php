<?php

namespace App\Filament\Models\User\Resources;

use App\Filament\Models\User\Resources\UserResource\Pages;
use App\Filament\Models\User\Resources\UserResource\RelationManagers;
use App\Models\SettingsApp;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{

    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['user']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['user']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['user']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['user']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['user']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['user']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['user']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['user']['sort'];

    public static function form(Form $form): Form
    {
        $avatarDisk = config('constants.disks.avatar');
        $me = Auth::user();
        $ownerRoleId = $me->roles->pluck('id')[0];
        $ownerRoleName = $me->roles->pluck('name')[0];

        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Avatar": "Avatar Upload is disabled!";

        return $form
            ->schema([
                Forms\Components\TextInput::make('firstname')
                    ->required()
                    ->maxLength(255)
                    ->hiddenOn('edit'),
                Forms\Components\TextInput::make('lastname')
                    ->required()
                    ->maxLength(255)
                    ->hiddenOn('edit'),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->hiddenOn('edit'),
                Forms\Components\TextInput::make('username')
                    ->maxLength(255)
                    ->hiddenOn('edit'),
                Forms\Components\DateTimePicker::make('email_verified_at')
                    ->visible(function (string $context) use($adminRoles, $me) : bool {
                        $res = false;
                        if($context === 'edit') {
                            $res = $me->hasAnyRole($adminRoles);
                        }
                        return $res;
                    }),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->maxLength(255)
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create'),
                Forms\Components\FileUpload::make('avatar')
                    ->label($label)
                    ->directory("$avatarDisk/$me->username")
                    ->default('demo/avatar.png')
                    ->image()
                    ->avatar()
                    ->imageEditor()
                    ->disabled(function (string $context) use($adminRoles, $me, $auth) : bool {
                        $res = $auth;
                        if(!$auth) {
                            $res = $me->hasAnyRole($adminRoles);
                        }
                        return !$res;
                    }),
                Forms\Components\Select::make('role')
                    ->label('Roles')
                    ->options(function () use($getRoles) {
                        $roles = Role::whereNot('name', $getRoles['superadmin'])->whereNot('name', $getRoles['admin'])->pluck('name', 'id');
                        return $roles;
                    })
                    ->default($ownerRoleId)
                    ->preload()
                    ->searchable()
                    ->visible(function (string $context) use($adminRoles, $me) : bool {
                        $res = false;
                        if($context === 'edit') {
                            $res = $me->hasAnyRole($adminRoles);
                        }
                        return $res;
                    }),
                Forms\Components\DateTimePicker::make('trial_ends_at')
                    ->hiddenOn('edit'),
                // Forms\Components\Toggle::make('active')
                //     ->required(),
                // Forms\Components\TextInput::make('inactivity_note')
                //     ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        $thumbDisk = config('constants.disks.thumbs');
        $getRoles = config('constants.roles');
        $getRolesIds = config('constants.roles_ids');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin'],
            // $getRoles['manager'],
            // $getRoles['editor']
        ];
        $ownerUser = Auth::user();
        $ownerId = Auth::id();

        // define('ADMIN_ROLES', $adminRoles);
        return $table
            ->modifyQueryUsing(function (Builder $query) use($getRoles, $adminRoles, $ownerUser, $ownerId) {
                if($ownerUser->hasAnyRole($adminRoles)) {
                    $query->whereNot('id', $ownerUser->hasAnyRole([$getRoles['superadmin']])? '-00-': config('constants.superadmin_id'))->orderBy('created_at', 'DESC');
                }
                else {
                    $query->whereId($ownerId);
                }
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('firstname')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lastname')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('username')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable()
                    ->formatStateUsing(function ($record) {
                        $timeAgo = $record->created_at->diffForHumans();
                        return $timeAgo;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ImageColumn::make('avatar')
                    ->state(function ($record) use($thumbDisk) {
                        return "$thumbDisk/$record->avatar";
                    })
                    ->searchable()
                    ->circular()
                    ->defaultImageUrl(url(config('constants.default_images_paths.avatar'))),
                Tables\Columns\TextColumn::make('id')
                    ->label('Roles')
                    ->formatStateUsing(function (User $user) {
                        $getRole = '';
                        $arr = $user->getRoleNames()->toArray();
                        $getRole = implode(', ', $arr);
                        return $getRole;
                    })
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('trial_ends_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('active')
                    ->getStateUsing(fn ($record) => is_null($record->deleted_at)? true: false)
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('red')
                    ->default(true),
                Tables\Columns\TextColumn::make('inactivity_note')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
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
                    ->formatStateUsing(function ($record) {
                        $timeAgo = $record->created_at->diffForHumans();
                        return $timeAgo;
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters(
                $ownerUser->hasAnyRole($adminRoles)?[TrashedFilter::make()]:[]
            )
            ->actions([
                // Tables\Actions\EditAction::make(),
                Action::make('Password') 
                    ->action(function (User $record, array $data) : void {
                        $record->update([
                            'password' => Hash::make($data['new_password']),
                        ]);

                        $message = "Password changed successfully.";
                        Notification::make()
                            ->title($message)
                            ->success()
                            ->send();
                    })
                    ->form([
                        Forms\Components\TextInput::make('new_password')
                            ->password()
                            ->label('New Password')
                            ->required()
                            ->rule(Password::default()),
                        Forms\Components\TextInput::make('new_password_confirmation')
                            ->password()
                            ->label('Confirm New Password')
                            ->rule('required', fn($get) => ! ! $get('new_password'))
                            ->same('new_password'),
                    ])
                    ->color('info')
                    ->icon('heroicon-o-key')
                    ->visible(function (User $record) use($adminRoles, $getRoles, $ownerUser, $ownerId) : bool {
                        $res = false;
                        $res = $ownerUser->hasAnyRole($adminRoles) && !$record->hasAnyRole([$getRoles['superadmin']]);
                        $res = $record->id == $ownerId || $ownerUser->hasAnyRole([$getRoles['superadmin']]);
                        return $res;
                    }),
                Action::make('Role') 
                    ->action(function (User $record, array $data): void {
                        $record->syncRoles([]);
                        $record->assignRole($data);

                        $message = "Role changed successfully.";
                        Notification::make()
                            ->title($message)
                            ->success()
                            ->send();
                    })
                    ->form([
                        Forms\Components\Select::make('id')
                        ->label('Change Role')
                        ->options(function () use($getRoles) {
                            $arr = [];
                            $roles = Role::all();
                            foreach ($roles as $key => $item) {
                                $getName = $item->name;
                                $getId = $item->id;
                                if($getName !== $getRoles['superadmin'] && $getName !== $getRoles['admin']) {
                                    $arr[$getName] = $getName;
                                }
                            }
                            return $arr;
                        })
                        // ->disableOptionWhen(function (string $value) use($getRolesIds): bool {
                        //     $res = false;
                        //     $res = $value == $getRolesIds['superadmin'] || $value == $getRolesIds['admin'];
                        //     return $res;
                        // })                        
                        // ->in(fn (Select $component): array => array_keys($component->getEnabledOptions()))
                        // ->relationship('roles', 'name')
                        // ->multiple()
                        ->preload()
                        ->searchable()
                        // ->searchPrompt('Search roles by their name')
                        // ->noSearchResultsMessage('No role found.')
                    ])
                    ->icon('heroicon-o-squares-plus')
                    ->visible(function (User $record) use($getRoles, $ownerUser, $ownerId) : bool {
                        $res = false;
                        $res = $ownerUser->can('update_role') && $ownerUser->hasAnyRole([$getRoles['superadmin'], $getRoles['admin']]) &&
                            !$record->hasAnyRole([$getRoles['superadmin']]) && $record->id !== $ownerId;
                        return $res;
                    }),
                Action::make('deactivate')
                    ->label(function(User $record) {
                        $label = "Deactivate";
                        if(!is_null($record->deleted_at)) {
                            $label = "Restore";
                        }
                        return $label;
                    })
                    ->color(function(User $record) {
                        $label = "warning";
                        if(!is_null($record->deleted_at)) {
                            $label = "success";
                        }
                        return $label;
                    })
                    ->icon(function(User $record) {
                        $label = 'heroicon-o-trash';
                        if(!is_null($record->deleted_at)) {
                            $label = "heroicon-o-arrow-uturn-left";
                        }
                        return $label;
                    })
                    ->action(function(User $record) {
                        $message = '';
                        if(!is_null($record->deleted_at)) {
                            $record->restore();
                            $message = "Record was restored successfully.";
                        }
                        else {
                            $record->delete();
                            $message = "Record was deactivated successfully.";
                        }
                        
                        Notification::make()
                            ->title($message)
                            ->success()
                            ->send();
                    })
                    ->visible(function (User $record) use($adminRoles, $getRoles, $ownerUser, $ownerId) : bool {
                        $res = false;
                        $res = ($ownerUser->hasAnyRole($adminRoles) && !$record->hasAnyRole([$getRoles['superadmin']])) || 
                            ($record->id == $ownerId && !$record->hasAnyRole([$getRoles['superadmin']]));
                        return $res;
                    }),
                Action::make('delete')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->action(function(User $record) {
                        $message = "Record was deleted successfully.";
                        $record->forceDelete();
                        
                        Notification::make()
                            ->title($message)
                            ->success()
                            ->send();
                    })
                    ->visible(function (User $record) use($adminRoles, $getRoles, $ownerUser, $ownerId) : bool {
                        $res = false;
                        $deletedAt = $record->deleted_at;
                        $resx = !is_null($deletedAt) && $ownerUser->hasAnyRole([$getRoles['superadmin']]);
                        $res = ($ownerUser->hasAnyRole($adminRoles) && !$record->hasAnyRole([$getRoles['superadmin']])) || 
                            $record->id == $ownerId;
                        return $res && $resx;
                    }),
                ])
            ->bulkActions(
                $ownerUser->hasAnyRole($adminRoles)?[Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ])]: []
            )
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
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

    public static function getEloquentQuery(): Builder
    {
        return parent:: getEloquentQuery()
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]);
    }

    public function isTableRecordSelectable(): ?bool
    {
        $ownerUser = Auth::user();
        $getRoles = config('constants.roles');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin'],
            $getRoles['manager'],
            $getRoles['editor'],
            $getRoles['registered']
        ];
        return $ownerUser->hasAnyRole([$getRoles['superadmin'], $getRoles['admin']]);
    }
}
