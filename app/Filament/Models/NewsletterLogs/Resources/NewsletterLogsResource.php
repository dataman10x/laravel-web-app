<?php

namespace App\Filament\Models\NewsletterLogs\Resources;

use App\Filament\Models\NewsletterLogs\Resources\NewsletterLogsResource\Pages;
use App\Filament\Models\NewsletterLogs\Resources\NewsletterLogsResource\RelationManagers;
use App\Models\NewsletterLogs;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewsletterLogsResource extends Resource
{
    protected static ?string $model = NewsletterLogs::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['newsletter_logs']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['newsletter_logs']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['newsletter_logs']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['newsletter_logs']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['newsletter_logs']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['newsletter_logs']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['newsletter_logs']['sort'];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('emails')
                    ->email()
                    ->required(),
                Forms\Components\TextInput::make('user_id')
                    ->label('User')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname;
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
                Tables\Columns\TextColumn::make('message.id')
                    ->label('Ref. Name')
                    ->formatStateUsing(function ($record) {
                        $message = $record->message;
                        $id = $message->id;
                        $label = $message->subject;
                        return "$label (ID: $id)";
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('emails')
                    ->label('Emails')
                    ->formatStateUsing(function ($record) {
                        $count = count($record->emails??[]);
                        return $count > 0? $count: '-n/a-';
                    }),
                Tables\Columns\TextColumn::make('user.id')
                    ->label('By')
                    ->formatStateUsing(function ($state) {
                        $user = User::find($state);
                        $name = $user->fullname;
                        $username = $user->username??'';
                        return "$name ($username)";
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Sent')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListNewsletterLogs::route('/'),
            'create' => Pages\CreateNewsletterLogs::route('/create'),
            'edit' => Pages\EditNewsletterLogs::route('/{record}/edit'),
        ];
    }
}
