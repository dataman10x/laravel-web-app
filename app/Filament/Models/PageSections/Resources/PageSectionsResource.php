<?php

namespace App\Filament\Models\PageSections\Resources;

use App\Filament\Models\PageSections\Resources\PageSectionsResource\Pages;
use App\Filament\Models\PageSections\Resources\PageSectionsResource\RelationManagers;
use App\Models\PageSections;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PageSectionsResource extends Resource
{
    protected static ?string $model = PageSections::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['page_section']['icon'];

    protected static ?string $slug = FILAMENT_NAV['page_section']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['page_section']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['page_section']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['page_section']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['page_section']['sort'];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('label')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('description')
                    ->maxLength(499),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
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
            'index' => Pages\ListPageSections::route('/'),
            'create' => Pages\CreatePageSections::route('/create'),
            'edit' => Pages\EditPageSections::route('/{record}/edit'),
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
}
