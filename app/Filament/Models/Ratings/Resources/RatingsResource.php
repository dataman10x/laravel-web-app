<?php

namespace App\Filament\Models\Ratings\Resources;

use App\Filament\Models\Ratings\Resources\RatingsResource\Pages;
use App\Filament\Models\Ratings\Resources\RatingsResource\RelationManagers;
use App\Models\Ratings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class RatingsResource extends Resource
{
    protected static ?string $model = Ratings::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['ratings']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['ratings']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['ratings']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['ratings']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['ratings']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['ratings']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['ratings']['sort'];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\TextInput::make('rating')
                //     ->required()
                //     ->numeric()
                //     ->default(1),
                // Forms\Components\TextInput::make('ratable_type')
                //     ->required()
                //     ->maxLength(255),
                // Forms\Components\TextInput::make('ratable_id')
                //     ->required()
                //     ->numeric(),
                // Forms\Components\TextInput::make('rater_type')
                //     ->required()
                //     ->maxLength(255),
                // Forms\Components\TextInput::make('rater_id')
                //     ->required()
                //     ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $getRoles = config('constants.roles');
        $ownerUser = Auth::user();
        
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ratable_type')
                    ->label('Target')
                    ->formatStateUsing(function ($record) {
                        $type = $record->ratable_type;
                        $id = $record->ratable_id;
                        $model = resolve($type);
                        $prefix = str_replace("App\Models\\", '', $type);
                        $item = $model->find($id);
                        $data = $item->title?? $item->fullname;
                        $res = "$prefix: $data";
                        return $res??'';
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('rater_type')
                    ->label('User')
                    ->formatStateUsing(function ($record) {
                        $type = $record->rater_type;
                        $id = $record->rater_id;
                        $model = resolve($type);
                        $prefix = str_replace("App\Models\\", '', $type);
                        $item = $model->find($id);
                        $data = $item->title?? $item->fullname;
                        $res = "$prefix: $data";
                        return $res??'';
                    })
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
                // Tables\Actions\EditAction::make(),
                Action::make('delete')
                    ->label(function($record) {
                        $label = "Delete";
                        if(!is_null($record->deleted_at)) {
                            $label = "Restore";
                        }
                        return $label;
                    })
                    ->color(function($record) {
                        $label = "warning";
                        if(!is_null($record->deleted_at)) {
                            $label = "success";
                        }
                        return $label;
                    })
                    ->icon(function($record) {
                        $label = 'heroicon-o-trash';
                        if(!is_null($record->deleted_at)) {
                            $label = "heroicon-o-arrow-uturn-left";
                        }
                        return $label;
                    })
                    ->action(function($record) {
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
                    ->visible(function ($record) use($getRoles, $ownerUser) : bool {
                        return $ownerUser->hasAnyRole([$getRoles['superadmin'], $getRoles['admin']]);
                    }),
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
            'index' => Pages\ListRatings::route('/'),
            'create' => Pages\CreateRatings::route('/create'),
            // 'edit' => Pages\EditRatings::route('/{record}/edit'),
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
