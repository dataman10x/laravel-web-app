<?php

namespace App\Filament\Models\ContentSmall\Resources;

use App\Filament\Models\ContentSmall\Resources\ContentSmallResource\Pages;
use App\Filament\Models\ContentSmall\Resources\ContentSmallResource\RelationManagers;
use App\Models\ContentSmall;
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

class ContentSmallResource extends Resource
{
    protected static ?string $model = ContentSmall::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['content_small']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['content_small']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['content_small']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['content_small']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['content_small']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['content_small']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['content_small']['sort'];

    public static function form(Form $form): Form
    {
        $booleanEnums = config('constants.boolean_enum_type_1');
        $me = Auth::user();

        return $form
            ->schema([
                Forms\Components\TextInput::make('id')
                    ->label('Content Name')
                    ->helperText('Name shows where this content is displayed')
                    ->readOnly(),
                Forms\Components\Textarea::make('data')
                    ->maxLength(500)
                    ->extraInputAttributes(['class'=>'min-h-90'])
                    ->columnSpanFull()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set) use($me)  {
                        $set('author_id', $me->id);
                    }),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\Select::make('author_id')
                ->label('Author')
                ->helperText("Set to: $me->fullname")
                ->options(User::whereId($me->id)->pluck('username', 'id'))
                ->default($me->id)
                ->required()
                ->selectablePlaceholder(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('data')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('author.id')
                    ->formatStateUsing(function ($record) {
                        $user = $record->author;
                        $res = $user->fullname??'';
                        return $res;
                    })
                    ->sortable()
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
            'index' => Pages\ListContentSmalls::route('/'),
            'create' => Pages\CreateContentSmall::route('/create'),
            'edit' => Pages\EditContentSmall::route('/{record}/edit'),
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
            $getRoles['admin'],
            $getRoles['manager'],
            $getRoles['editor'],
            $getRoles['registered']
        ];
        return $ownerUser->hasAnyRole([$getRoles['superadmin'], $getRoles['admin']]);
    }
}
