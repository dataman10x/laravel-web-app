<?php

namespace App\Filament\Models\Testimonials\Resources;

use App\Filament\Models\Testimonials\Resources\TestimonialsResource\Pages;
use App\Filament\Models\Testimonials\Resources\TestimonialsResource\RelationManagers;
use App\Models\SettingsApp;
use App\Models\Testimonials;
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

class TestimonialsResource extends Resource
{
    protected static ?string $model = Testimonials::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['testimonials']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['testimonials']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['testimonials']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['testimonials']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['testimonials']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['testimonials']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['testimonials']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();
        $avatarDisk = config('constants.disks.avatar');
        $avatarGuests = config('constants.disks.guests');
        
        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Avatar": "Avatar upload is disabled!";

        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->hiddenOn('edit'),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->hiddenOn('edit'),
                Forms\Components\TextArea::make('message')
                    ->required()
                    ->maxLength(500)
                    ->hiddenOn('edit'),
                Forms\Components\FileUpload::make('avatar')
                    ->label($label)
                    ->directory("$avatarDisk/$avatarGuests")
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
                Forms\Components\Select::make('approved_by')
                    ->helperText("Set to: $me->fullname")
                    ->options(User::whereId($me->id)->pluck('username', 'id'))
                    ->default(fn ($state) => !is_null($state->approved_by??null)? $state->approved_by: $me->id)
                    ->live(onBlur: true),
                    // ->afterStateUpdated(fn (Set $set, ?string $state) => is_null($state)? $set('approved_by', $me->id): $state)
                    // ->hiddenOn('edit'),
                Forms\Components\Toggle::make('is_approved')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $getRoles = config('constants.roles');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin'],
            // $getRoles['manager'],
            // $getRoles['editor']
        ];
        $me = Auth::user();

        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->searchable()
                    ->circular()
                    ->defaultImageUrl(url(config('constants.default_images_paths.avatar'))),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('message')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_approved')
                    ->label('Live')
                    ->boolean(),
                Tables\Columns\TextColumn::make('approved_by')
                    ->label('Approved')
                    ->formatStateUsing(function ($record) {
                        $user = $record->approvedBy;
                        $res = $user->fullname??'';
                        return $res;
                    })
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
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions(
                $me->hasAnyRole($adminRoles)?[Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ])]: []
            );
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonials::route('/create'),
            'edit' => Pages\EditTestimonials::route('/{record?}/edit'),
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
