<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class TimelineImages extends Model
{
    use ImageOptimizer;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'timeline_images';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'record_id',
        'label',
        'image',
        'image_orig',
        'author_id',
        'order_number'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    // protected $hidden = [
    //     'label',
    // ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'image' => 'json',
            'image_orig' => 'json',
            'order_number' => 'integer'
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
            $thumbDisk = config('constants.disks.thumbs');
            $images = $gallery->image;
            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    Storage::disk('public')->delete($media);
                    Storage::disk('public')->delete("$thumbDisk/$media");
                }
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function record(): BelongsTo
    {
        return $this->belongsTo(TimelineRecords::class, 'record_id');
    }
}
