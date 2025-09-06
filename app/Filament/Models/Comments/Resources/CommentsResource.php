<?php

namespace App\Filament\Models\Comments\Resources;

use App\Filament\Models\Comments\Resources\CommentsResource\Pages;
use App\Filament\Models\Comments\Resources\CommentsResource\RelationManagers;
use App\Models\Comments;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class CommentsResource extends Resource
{
    protected static ?string $model = Comments::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['comments']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['comments']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['comments']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['comments']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['comments']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['comments']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['comments']['sort'];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\TextInput::make('comment')
                //     ->required()
                //     ->maxLength(500),
                // Forms\Components\TextInput::make('commentable_type')
                //     ->required()
                //     ->maxLength(255),
                // Forms\Components\TextInput::make('commentable_id')
                //     ->required()
                //     ->numeric(),
                // Forms\Components\TextInput::make('commenter_type')
                //     ->required()
                //     ->maxLength(255),
                // Forms\Components\TextInput::make('commenter_id')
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
                Tables\Columns\TextColumn::make('comment')
                    ->searchable(),
                Tables\Columns\TextColumn::make('commentable_type')
                    ->label('Target')
                    ->formatStateUsing(function ($record) {
                        $type = $record->commentable_type;
                        $id = $record->commentable_id;
                        $model = resolve($type);
                        $prefix = str_replace("App\Models\\", '', $type);
                        $item = $model->find($id);
                        $data = $item->title?? $item->fullname;
                        $res = "$prefix: $data";
                        return $res??'';
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('commenter_type')
                    ->label('User')
                    ->formatStateUsing(function ($record) {
                        $type = $record->commenter_type;
                        $id = $record->commenter_id;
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
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Action::make('deactivate')
                    ->label(function($record) {
                        $label = "Deactivate";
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
                Action::make('delete')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->action(function($record) {
                        $message = "Record was deleted successfully.";
                        $record->forceDelete();
                        
                        Notification::make()
                            ->title($message)
                            ->success()
                            ->send();
                    })
                    ->visible(function ($record) use($getRoles, $ownerUser) : bool {
                        $deletedAt = $record->deleted_at;
                        return !is_null($deletedAt) && $ownerUser->hasAnyRole([$getRoles['superadmin'], $getRoles['admin']]);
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
            'index' => Pages\ListComments::route('/'),
            'create' => Pages\CreateComments::route('/create'),
            // 'edit' => Pages\EditComments::route('/{record}/edit'),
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
        return $ownerUser->hasAnyRole([$getRoles['superadmin'], $getRoles['admin']]);
    }
}
