<?php

namespace App\Filament\Models\Page\Resources;

use App\Filament\Models\Page\Resources\PageResource\Pages;
use App\Filament\Models\Page\Resources\PageResource\RelationManagers;
use App\Models\Page;
use App\Models\PageSections;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['page']['icon'];

    protected static ?string $slug = FILAMENT_NAV['page']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['page']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['page']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['page']['sort'];

    public static function form(Form $form): Form
    {
        $diskPage = config('constants.disks.page');
        $booleanEnums = config('constants.boolean_enum_type_1');
        $rangeEnums = config('constants.range_enum_type_1');
        $me = Auth::user();
        $getKeys = Page::where('is_default', true)->pluck('slug')->toArray();
        $getPages = Page::where('status', $booleanEnums[0])->pluck('title', 'id');
        $getPageSections = PageSections::all()->pluck('label', 'id');
        $attachmentDirectory = $form->model->attachments_directory ?? $diskPage;

        return $form
            ->schema([
                Forms\Components\TextInput::make('error')
                // ->columnSpan(2)
                ->columnSpanFull()
                ->disabled()
                ->extraInputAttributes(['class'=>'shadow-sm border border-gray-300 bg-danger'])
                ->hidden(fn (?string $state) => $state == ''? true: false),
                Forms\Components\TextInput::make('title')
                    ->live(onBlur: true)
                    // ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                    ->afterStateUpdated(function (Set $set, ?string $state) use($getKeys)  {
                        $slug = Str::slug($state);
                        $getPages = Page::where('slug', $slug)->first();
                        if(in_array($slug, $getKeys)) {
                            $set('error', "$slug is restricted page name");
                            $set('slug', null);
                        }
                        else if(!is_null($getPages)) {
                            $set('error', "$slug already exist as a page. You may edit instead");
                            $set('slug', null);
                        }
                        else {
                            $set('slug', $slug);
                        }
                    })
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(191),
                Forms\Components\Select::make('author_id')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options([$me->id => "$me->fullname ($me->username)"])
                    ->default($me->id)
                    ->selectablePlaceholder(false)
                    ->required(),
                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->directory($diskPage)
                    ->imageEditor(),
                Forms\Components\TextInput::make('excerpt')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state) use($getKeys)  {
                        $set('meta_description', $state);
                    })
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('body')
                    ->required()
                    ->columnSpanFull()
                    ->extraInputAttributes(['class'=>'min-h-90'])
                    ->fileAttachmentsDirectory(function(Get $get) use ($attachmentDirectory) {
                        $slugPath = $get('slug');
                        return "$attachmentDirectory/$slugPath";
                     }),
                Forms\Components\Textarea::make('meta_description')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('meta_keywords')
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\Select::make('allow_comments')
                    ->required()
                    ->options([
                        "$booleanEnums[0]" => ucfirst($booleanEnums[0]),
                        "$booleanEnums[1]" => ucfirst($booleanEnums[1]),
                    ])
                    ->default($booleanEnums[0]),
                Forms\Components\Select::make('order_number')
                    ->helperText('0 has highest preference')
                    ->required()
                    ->options([
                        "$rangeEnums[0]" => $rangeEnums[0],
                        "$rangeEnums[1]" => $rangeEnums[1],
                        "$rangeEnums[2]" => $rangeEnums[2],
                        "$rangeEnums[3]" => $rangeEnums[3],
                        "$rangeEnums[4]" => $rangeEnums[4],
                        "$rangeEnums[5]" => $rangeEnums[5],
                        "$rangeEnums[6]" => $rangeEnums[6],
                        "$rangeEnums[7]" => $rangeEnums[7],
                        "$rangeEnums[8]" => $rangeEnums[8],
                        "$rangeEnums[9]" => $rangeEnums[9]
                    ])
                    ->default($rangeEnums[0]),
                Forms\Components\Select::make('parent_id')
                    ->label('Parent')
                    ->options($getPages)
                    ->searchable(),
                Forms\Components\Select::make('parent_section_id')
                    ->label('Parent Section Name')
                    ->options($getPageSections)
                    ->searchable(),
                Forms\Components\Select::make('child_section_id')
                    ->label('Child Section Name')
                    ->options($getPageSections)
                    ->searchable(),
                Forms\Components\Toggle::make('is_default')
                    ->label('Set as Default Page')
                    ->required(),
                Forms\Components\TextInput::make('lockcode')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        $thumbDisk = config('constants.disks.thumbs');
        $booleanEnums = config('constants.boolean_enum_type_1');

        return $table
            ->modifyQueryUsing(function (Builder $query) {
                // $userId = Auth::user()->id;
                // $query->where('author_id', $userId);
            })
            ->striped()
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image')
                    ->state(function ($record) use($thumbDisk) {
                        return "$thumbDisk/$record->image";
                    }),
                Tables\Columns\TextColumn::make('author_id')
                    ->label('Author')
                    ->formatStateUsing(function ($record) {
                        $user = $record->author;
                        $res = $user->fullname??'';
                        return $res;
                    })
                    ->sortable()
                    ->searchable(),
                Tables\Columns\IconColumn::make('status')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->status == $booleanEnums[0]? true: false;
                        return $res;
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('gray')
                    ->default(true),
                Tables\Columns\IconColumn::make('is_default')
                    ->boolean(),
                Tables\Columns\TextColumn::make('parent_id')
                    ->label('Parent')
                    ->formatStateUsing(function ($state) {
                        $page = Page::find($state);
                        $res = $page->title??'';
                        return $res;
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('lockcode')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent_section_id')
                    ->label('Parent Label')
                    ->formatStateUsing(function ($state) {
                        $labl = PageSections::find($state);
                        $res = $labl->label??'';
                        return $res;
                    })
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('child_section_id')
                    ->label('Sub Label')
                    ->formatStateUsing(function ($state) {
                        $labl = PageSections::find($state);
                        $res = $labl->label??'';
                        return $res;
                    })
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('excerpt')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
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
