<?php

namespace App\Filament\Models\NewsletterSubscribers\Resources;

use App\Filament\Models\NewsletterSubscribers\Resources\NewsletterSubscribersResource\Pages;
use App\Filament\Models\NewsletterSubscribers\Resources\NewsletterSubscribersResource\RelationManagers;
use App\Models\NewsletterSubscribers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewsletterSubscribersResource extends Resource
{
    protected static ?string $model = NewsletterSubscribers::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['newsletter_subscribers']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['newsletter_subscribers']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['newsletter_subscribers']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['newsletter_subscribers']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['newsletter_subscribers']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['newsletter_subscribers']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['newsletter_subscribers']['sort'];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('id')
                    ->label('Email'),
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
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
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
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListNewsletterSubscribers::route('/'),
            'create' => Pages\CreateNewsletterSubscribers::route('/create'),
            'edit' => Pages\EditNewsletterSubscribers::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
