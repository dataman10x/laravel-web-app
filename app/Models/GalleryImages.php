<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class GalleryImages extends Model
{
    use HasFactory, Notifiable, ImageOptimizer;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'gallery_images';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'image',
        'image_orig',
        'placement',
        'author_id',
        'order_number',
        'collection_name'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'image' => 'json',
            'image_orig' => 'json'
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($gallery) {
            $thumbDisk = config('constants.disks.thumbs');
            $images = $gallery->image;
            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    $gallery->createThumbnail($media, $thumbDisk);
                }
            }
        });

        static::updated(function ($gallery) {
            $thumbDisk = config('constants.disks.thumbs');
            $images = $gallery->image;
            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    $gallery->createThumbnail($media, $thumbDisk);
                }
            }
        });
        
        static::deleting(function ($gallery) {
            $disk = config('constants.disks.gallery');
            $thumbDisk = config('constants.disks.thumbs');
            $images = $gallery->image;
            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    Storage::disk('public')->delete($media);
                    Storage::disk('public')->delete("$thumbDisk/$media");
                }
            }
            // Storage::disk('public')->deleteDirectory("$disk/$post->slug");
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function galleryOnly()
    { // throws error
        $galleryEnumType1Keys = config('constants.gallery_enum_type_1', ['GALLERY', 'SLIDER', 'BOTH']);
        $data = self::where('placement', $galleryEnumType1Keys[0])->get();
        return $data;
    }

    public function sliderOnly()
    { // throws error
        $galleryEnumType1Keys = config('constants.gallery_enum_type_1', ['GALLERY', 'SLIDER', 'BOTH']);
        $data = self::where('placement', $galleryEnumType1Keys[1])->get();
        return $data;
    }

    public function both()
    { // throws error
        $galleryEnumType1Keys = config('constants.gallery_enum_type_1', ['GALLERY', 'SLIDER', 'BOTH']);
        $data = self::where('placement', $galleryEnumType1Keys[2])->get();
        return $data;
    }

    public function gallerySiblings()
    { // throws error
        $galleryEnumType1Keys = config('constants.gallery_enum_type_1', ['GALLERY', 'SLIDER', 'BOTH']);
        $collectionName = $this->getAttributeValue('collection_name');
        $data = self::where('placement', $galleryEnumType1Keys[0])->where('collection_name', $collectionName)->get();
        return $data;
    }

    public function galleryCollections()
    { // throws error
        $galleryEnumType1Keys = config('constants.gallery_enum_type_1', ['GALLERY', 'SLIDER', 'BOTH']);
        $limit = config('constants.items_paginator_max');
        $images = self::where('placement', $galleryEnumType1Keys[0])->orderBy('created_at', 'desc')->select(['id', 'image', 'collection_name', 'author_id', 'created_at']);
        $res = [];
        $arr = $images->map(function($item) use($res, $galleryEnumType1Keys) {
            $label = $item->collection_name;
            if(!in_array($label, $res)) {
                $images = $item->image;
                $firstImage = $images[0]??null;
                $getCollectionImages = self::where('placement', $galleryEnumType1Keys[0])->where('collection_name', $label)->pluck('image');
                $countImages = array_merge($getCollectionImages);
                
                return [
                    'id' => $item->id,
                    'image' => $firstImage,
                    'countImages' =>$countImages,
                    'label' => $label,
                    'author' => $item->author,
                    'authorId' => $item->author_id,
                    'date' => $item->created_at->diffForHumans
                ];
            }
        });
        return $arr;
    }
}
