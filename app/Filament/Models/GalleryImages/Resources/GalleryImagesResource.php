<?php

namespace App\Filament\Models\GalleryImages\Resources;

use App\Filament\Models\GalleryImages\Resources\GalleryImagesResource\Pages;
use App\Filament\Models\GalleryImages\Resources\GalleryImagesResource\RelationManagers;
use App\Models\GalleryImages;
use App\Models\SettingsApp;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class GalleryImagesResource extends Resource
{
    protected static ?string $model = GalleryImages::class;

    protected static ?string $navigationIcon = FILAMENT_NAV['gallery_images']['icon'];

    protected static ?string $activeNavigationIcon = FILAMENT_NAV['gallery_images']['iconx'];

    protected static ?string $slug = FILAMENT_NAV['gallery_images']['slug'];

    protected static ?string $navigationLabel = FILAMENT_NAV['gallery_images']['label'];

    protected static ?string $navigationBadgeTooltip = FILAMENT_NAV['gallery_images']['description'];

    protected static ?string $navigationGroup = FILAMENT_NAV['gallery_images']['group'];

    // protected static ?string $navigationParentItem = FILAMENT_NAV['page']['group'];

    protected static ?int $navigationSort = FILAMENT_NAV['gallery_images']['sort'];

    public static function form(Form $form): Form
    {
        $diskGallery = config('constants.disks.gallery');
        $rangeEnums = config('constants.range_enum_type_1');
        $galleryEnums = config('constants.gallery_enum_type_1');
        $maxUpload = config('constants.max_gallery_upload');
        $me = Auth::user();

        $getOrderNumber = self::getEnum($rangeEnums);
        $getGalleryType = self::getEnum($galleryEnums);
        
        $getRoles = config('constants.roles');
        $booleanArr = config('constants.boolean_enum_type_1');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];
        $appSettings = SettingsApp::find(config('constants.settings_app_keys.users_can_upload'));
        $auth = $appSettings->status == $booleanArr[0]? true: false;
        $label = $auth || $me->hasAnyRole($adminRoles)?"Upload max. $maxUpload images": "Image upload is disabled!";

        return $form
            ->schema([
                Forms\Components\FileUpload::make('image')
                    ->label($label)
                    ->image()
                    ->storeFileNamesIn('image_orig')
                    ->directory($diskGallery)
                    ->imageEditor()
                    ->multiple()
                    ->reorderable()
                    ->maxFiles($maxUpload)
                    ->panelLayout('grid')
                    ->required()
                    ->disabled(function (string $context) use($adminRoles, $me, $auth) : bool {
                        $res = $auth;
                        if(!$auth) {
                            $res = $me->hasAnyRole($adminRoles);
                        }
                        return !$res;
                    }),
                Forms\Components\Select::make('placement')
                    ->helperText('Where you wish the images to be displayed')
                    ->required()
                    ->options($getGalleryType)
                    ->default($galleryEnums[0]),
                Forms\Components\Select::make('author_id')
                    ->label('Author')
                    ->helperText("Set to: $me->fullname")
                    ->options(User::whereId($me->id)->pluck('username', 'id'))
                    ->default($me->id)
                    ->selectablePlaceholder(false)
                    ->required(),
                Forms\Components\Select::make('order_number')
                    ->helperText('0 has highest preference')
                    ->required()
                    ->options($getOrderNumber)
                    ->default($rangeEnums[0]),
                Forms\Components\TextInput::make('collection_name')
                    ->maxLength(255)
                    ->default('general'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $thumbDisk = config('constants.disks.thumbs');

        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $query->orderBy('created_at', 'DESC');
            })
            ->striped()
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                ->state(function ($record) use($thumbDisk) {
                    $img = $record->image[0];
                    return "$thumbDisk/$img";
                })
                ->extraImgAttributes(function ($record) {
                    $imgs = count($record->image);
                    return ['title' => "Images included: $imgs"];
                }),
                Tables\Columns\TextColumn::make('placement'),
                Tables\Columns\TextColumn::make('author.id')
                    ->formatStateUsing(function ($record) {
                        $user = $record->author;
                        $res = $user->fullname??'';
                        return $res;
                    }),
                Tables\Columns\TextColumn::make('order_number')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('collection_name')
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
            'index' => Pages\ListGalleryImages::route('/'),
            'create' => Pages\CreateGalleryImages::route('/create'),
            'edit' => Pages\EditGalleryImages::route('/{record}/edit'),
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

    protected static function getEnum($enumList)
    {
        $arr = [];

        foreach ($enumList as $key => $value) {
            $arr["$value"] = $value;
        }

        return $arr;
    }
}
