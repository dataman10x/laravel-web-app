<?php

namespace App\Filament\Models\Profiles\Resources;

use App\Filament\Models\Profiles\Resources\ProfilesResource\Pages;
use App\Filament\Models\Profiles\Resources\ProfilesResource\RelationManagers;
use App\Models\Profiles;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilesResource extends Resource
{
    protected static ?string $model = Profiles::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['profiles']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['profiles']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['profiles']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['profiles']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['profiles']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['profiles']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['profiles']['sort'];

    public static function form(Form $form): Form
    {
        $diskProfile = config('constants.disks.profile');
        $diskAbout = config('constants.disks.about');
        $profileTypeKeys = config('constants.profile_type_keys');
        $typeArr = array_keys($profileTypeKeys);
        $me = Auth::user();
        $attachmentDirectory = $form->model->attachments_directory ?? $diskAbout;

        return $form
            ->schema([
                Forms\Components\Select::make('id')
                    ->label("User")
                    ->helperText("Set to: $me->fullname")
                    ->options(User::whereId($me->id)->pluck('username', 'id'))
                    ->default($me->id)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => is_null($state)? $set('id', $me->id): $state),
                Forms\Components\TextInput::make('tagline')
                    ->helperText('Edit tagline to also delete all uploaded photos under your profile')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state) use($me, $diskProfile, $diskAbout) {
                        $profile = Profiles::find($me->id);
                        if(!is_null($profile) && $state !== '') {
                            $profile->update(['photos' => null]);
                            Storage::disk('public')->deleteDirectory("$diskProfile/$me->username");
                            Storage::disk('public')->deleteDirectory("$diskAbout/$me->username");
                        }                        
                    }),
                Forms\Components\RichEditor::make('about')
                    ->required()
                    ->columnSpanFull()
                    ->extraInputAttributes(['class'=>'min-h-90'])
                    ->fileAttachmentsDirectory(function() use ($attachmentDirectory, $me) {
                        return "$attachmentDirectory/$me->username";
                    }),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->maxLength(255),
                Forms\Components\TextInput::make('address')
                    ->maxLength(255),
                Forms\Components\FileUpload::make('photos')
                    ->image()
                    ->directory("$diskProfile/$me->username")
                    ->imageEditor()
                    ->reorderable()
                    ->multiple(),
                Forms\Components\Select::make('ban_users')
                    ->label('Ban Users')
                    ->multiple()
                    ->options(User::all()->where('id', '<>', $me->id)->where('id', '<>', '1')->where('id', '<>', '2')->pluck('fullname', 'id'))
                    ->searchable()
                    ->preload()
                    ->selectablePlaceholder(false),
                Forms\Components\Select::make('type')
                    ->required()
                    ->options([
                        "$typeArr[0]" => ucfirst($typeArr[0]),
                        "$typeArr[1]" => ucfirst($typeArr[1]),
                        "$typeArr[2]" => ucfirst($typeArr[2]),
                        "$typeArr[3]" => ucfirst($typeArr[3]),
                        "$typeArr[4]" => ucfirst($typeArr[4]),
                    ])
                    ->default($typeArr[0]),
                Forms\Components\TextInput::make('facebook_social')
                    ->maxLength(255),
                Forms\Components\TextInput::make('whatsapp_social')
                    ->maxLength(255),
                Forms\Components\TextInput::make('x_social')
                    ->maxLength(255),
                Forms\Components\TextInput::make('youtube_social')
                    ->maxLength(255),
                Forms\Components\TextInput::make('website_social')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $userId = Auth::id();
                $query->whereId($userId);
            })
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tagline')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('address')
                    ->searchable(),
                Tables\Columns\TextColumn::make('ban_users')
                    ->formatStateUsing(function ($record) {
                        $arr = [];
                        $res = '--NONE--';
                        $banUsers = $record->ban_users;
                        if(is_array($banUsers)) {
                            foreach ($banUsers as $key => $value) {
                                $user = User::find($value);
                                if(!is_null($user)) {
                                    array_push($arr, $user->fullname);
                                }
                            }
                            $res = implode(', ', $arr);
                        }
                        return $res;
                    })
                    ->color('danger')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('facebook_social')
                    ->searchable(),
                Tables\Columns\TextColumn::make('whatsapp_social')
                    ->searchable(),
                Tables\Columns\TextColumn::make('x_social')
                    ->searchable(),
                Tables\Columns\TextColumn::make('youtube_social')
                    ->searchable(),
                Tables\Columns\TextColumn::make('website_social')
                    ->searchable(),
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
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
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
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfiles::route('/create'),
            'edit' => Pages\EditProfiles::route('/{record}/edit'),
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
}
