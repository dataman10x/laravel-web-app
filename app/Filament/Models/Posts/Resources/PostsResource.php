<?php

namespace App\Filament\Models\Posts\Resources;

use App\Filament\Models\Posts\Resources\PostsResource\Pages;
use App\Filament\Models\Posts\Resources\PostsResource\RelationManagers;
use App\Models\Posts;
use App\Models\SettingsApp;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class PostsResource extends Resource
{
    protected static ?string $model = Posts::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['posts']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['posts']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['posts']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['posts']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['posts']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['posts']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['posts']['sort'];

    public static function form(Form $form): Form
    {
        $diskPost = config('constants.disks.post');
        $booleanEnums = config('constants.boolean_enum_type_1');
        $postEnums = config('constants.post_enum_type_1');
        $me = Auth::user();
        $attachmentDirectory = $form->model->attachments_directory ?? $diskPost;

        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Image": "Image upload is disabled!";

        $getPostEnum = self::getEnumWithCap($postEnums);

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
                    ->afterStateUpdated(function (Set $set, ?string $state) {
                        $slug = Str::slug($state);
                        $getPosts = Posts::where('slug', $slug)->first();
                        if(!is_null($getPosts)) {
                            $set('error', "$slug already exist as a post. You may edit instead");
                            $set('slug', null);
                        }
                        else {
                            $set('slug', $slug);
                            $set('seo_title', $state);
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
                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name'),
                Forms\Components\FileUpload::make('image')
                    ->label($label)
                    ->image()
                    ->directory(function(Get $get) use ($diskPost) {
                        $slugPath = $get('slug');
                        return "$diskPost/$slugPath";
                    })
                    ->imageEditor()
                    ->required()
                    ->disabled(function (string $context) use($adminRoles, $me, $auth) : bool {
                        $res = $auth;
                        if(!$auth) {
                            $res = $me->hasAnyRole($adminRoles);
                        }
                        return !$res;
                    }),
                Forms\Components\TextInput::make('seo_title')
                    ->maxLength(191),
                Forms\Components\Textarea::make('excerpt')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, ?string $state) {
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
                Forms\Components\Toggle::make('featured')
                    ->required(),
                Forms\Components\Textarea::make('meta_keywords'),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options($getPostEnum),
                Forms\Components\Select::make('allow_comments')
                    ->required()
                    ->options($booleanEnums)
                    ->default($booleanEnums[0]),
            ]);
    }

    public static function table(Table $table): Table
    {
        $thumbDisk = config('constants.disks.thumbs');
        $booleanEnums = config('constants.boolean_enum_type_1');

        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('created_at', 'DESC');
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
                Tables\Columns\TextColumn::make('category.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\IconColumn::make('allow_comments')
                    ->label('Comments')
                    ->getStateUsing(function ($record) use($booleanEnums) {
                        $res =  $record->allow_comments == $booleanEnums[0]? true: false;
                        return $res;
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-mark')
                    ->falseColor('gray')
                    ->default(true),
                Tables\Columns\IconColumn::make('featured')
                    ->boolean(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('excerpt')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('seo_title')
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePosts::route('/create'),
            'edit' => Pages\EditPosts::route('/{record}/edit'),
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

    protected static function getEnumWithCap($enumList)
    {
        $arr = [];

        foreach ($enumList as $key => $value) {
            $arr["$value"] = ucfirst($value);
        }

        return $arr;
    }
}
