<?php

namespace App\Filament\Models\TeamMembers\Resources;

use App\Filament\Models\TeamMembers\Resources\TeamMembersResource\Pages;
use App\Filament\Models\TeamMembers\Resources\TeamMembersResource\RelationManagers;
use App\Models\SettingsApp;
use App\Models\TeamMembers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class TeamMembersResource extends Resource
{
    protected static ?string $model = TeamMembers::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['team_members']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['team_members']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['team_members']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['team_members']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['team_members']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['team_members']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['team_members']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['team_members']['sort'];

    public static function form(Form $form): Form
    {
        $diskTeam = config('constants.disks.team');
        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $me = Auth::user();
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Avatar": "Avatar Upload is disabled!";

        $teamDir = $diskTeam;
        $isAvatar = false;
        
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label("User")
                    ->helperText("Select 'No Account' if Member has no Account")
                    ->options(function () {
                        $users = User::pluck('username', 'id');
                        $newArr = [null => 'No Account'];
                        $newArr = [$newArr, ...$users];
                        return $newArr;
                    })
                    ->default(null),
                Forms\Components\TextInput::make('fullname')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('position')
                    ->maxLength(255),
                Forms\Components\FileUpload::make('avatar')
                    ->label($label)
                    ->directory(function(Get $get) use($diskTeam) {
                        $fullname = $get('fullname');
                        $fullname = str_replace(' ', '-', $fullname);
                        $fullname = str_replace('.', '', $fullname);
                        $dir = "$diskTeam/$fullname";
                        return $dir;
                    })
                    ->default('demo/avatar.png')
                    ->image()
                    ->avatar()
                    ->imageEditor(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $thumbDisk = config('constants.disks.thumbs');

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user_id')
                    ->label('User')
                    ->formatStateUsing(function ($state) {
                        $res = 'NO Account';
                        $user = User::find($state);
                        if(!is_null($user)) {
                            $res = $user->username?? $res;
                        }
                        return $res;
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('fullname')
                    ->searchable(),
                Tables\Columns\TextColumn::make('position')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('avatar')
                    ->state(function ($record) use($thumbDisk) {
                        return "$thumbDisk/$record->avatar";
                    })
                    ->searchable()
                    ->circular()
                    ->defaultImageUrl(url(config('constants.default_images_paths.avatar'))),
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
            'index' => Pages\ListTeamMembers::route('/'),
            'create' => Pages\CreateTeamMembers::route('/create'),
            'edit' => Pages\EditTeamMembers::route('/{record}/edit'),
        ];
    }
}
