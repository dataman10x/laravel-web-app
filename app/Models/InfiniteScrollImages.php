<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class InfiniteScrollImages extends Model
{
    use ImageOptimizer;
    
    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'infinite_scroll_images';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'sub_title',
        'summary',
        'link_url',
        'avatar',
        'size_width',
        'order_number',
        'author_id'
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
            'order_number' => 'integer'
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($scroller) {            
            // create avatar thumb
            $thumbDisk = config('constants.disks.thumbs');
            $media = $scroller->avatar;

            $scroller->createThumbnail($media, "$thumbDisk");
        });

        static::updated(function ($scroller) {            
            // create avatar thumb
            $thumbDisk = config('constants.disks.thumbs');
            $media = $scroller->avatar;

            $scroller->createThumbnail($media, "$thumbDisk");
        });
        
        static::deleted(function ($scroller) {
            $defaultAvatar = config('constants.default_images_paths.no_image');
            $thumbDisk = config('constants.disks.thumbs');
            $scrollerAvatar = $scroller->avatar;

            if($scrollerAvatar !== $defaultAvatar) {
                Storage::disk('public')->delete("$scrollerAvatar");
                Storage::disk('public')->delete("$thumbDisk/$scrollerAvatar");
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
