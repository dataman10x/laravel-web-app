<?php

namespace App\Filament\Models\Guests\Resources;

use App\Filament\Models\Guests\Resources\GuestsResource\Pages;
use App\Filament\Models\Guests\Resources\GuestsResource\RelationManagers;
use App\Models\Guests;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class GuestsResource extends Resource
{
    protected static ?string $model = Guests::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['guests']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['guests']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['guests']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['guests']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['guests']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['guests']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['guests']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['guests']['sort'];

    public static function form(Form $form): Form
    {
        $me = Auth::user();
        $superAdmnId = config('constants.superadmin_id');
        $admnId = config('constants.admin_id');

        return $form
            ->schema([
                Forms\Components\Select::make('id')
                    ->label("Guest")
                    ->helperText("Select account as Guest. This will be excluded from Users list")
                    ->options(User::whereNot('id', $me->id)->whereNot('id', $superAdmnId)->whereNot('id', $admnId)->pluck('username', 'id'))
                    ->required(),
                Forms\Components\TextArea::make('note')
                    ->maxLength(300),
                Forms\Components\Select::make('assigned_by')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options(User::whereId($me->id)->pluck('username', 'id'))
                    ->default($me->id)
                    ->selectablePlaceholder(false)
                    ->required(),
                Forms\Components\DateTimePicker::make('start_at'),
                Forms\Components\DateTimePicker::make('end_at'),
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
        $ownerUser = Auth::user();
        $ownerId = Auth::id();

        return $table
            ->modifyQueryUsing(function (Builder $query) use($getRoles, $adminRoles, $ownerUser, $ownerId) {
                if($ownerUser->hasAnyRole($adminRoles)) {
                    $query->whereNot('id', $ownerUser->hasAnyRole([$getRoles['superadmin']])? '-00-': config('constants.superadmin_id'))
                        ->whereNot('id', $ownerId)->orderBy('created_at', 'DESC');
                }
                else {
                    $query->whereId('-00-');
                }
            })
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Guest')
                    ->formatStateUsing(function ($record) {
                        $user = $record->user;
                        $res = "$user->fullname ($user->username)"??'';
                        return $res;
                    })
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('note')
                    ->searchable(),
                Tables\Columns\TextColumn::make('assigned_by')
                    ->label('Assigned by')
                    ->formatStateUsing(function ($record) {
                        $user = $record->assignedBy;
                        $res = $user->fullname??'';
                        return $res;
                    })
                    ->sortable()
                    ->searchable(),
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
            'index' => Pages\ListGuests::route('/'),
            'create' => Pages\CreateGuests::route('/create'),
            // 'edit' => Pages\EditGuests::route('/{record}/edit'),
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
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        return $ownerUser->hasAnyRole($adminRoles);
    }
}
