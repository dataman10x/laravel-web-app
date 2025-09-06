<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TimelineRecords extends Model implements Viewable
{
    use InteractsWithViews, ImageOptimizer;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'timeline_records';
    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'timeline_id',
        'label',
        'slug',
        'summary',
        'detail',
        'record_avatar',
        'type',
        'icon',
        'author_id',
        'record_at'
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
            'record_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($record) {            
            // create avatar thumb
            $thumbDisk = config('constants.disks.thumbs');
            $media = $record->record_avatar;

            $defaultAvatar = config('constants.default_images_paths.record_avatar');
            if($media !== $defaultAvatar) {
                $record->createThumbnail($media, "$thumbDisk");
            }

        });

        static::updated(function ($record) {            
            // update avatar thumb
            $thumbDisk = config('constants.disks.thumbs');
            $media = $record->record_avatar;

            $defaultAvatar = config('constants.default_images_paths.record_avatar');
            if($media !== $defaultAvatar) {
                $record->createThumbnail($media, "$thumbDisk");
            }
        });

        
        static::deleted(function ($record) {
            $defaultAvatar = config('constants.default_images_paths.record_avatar');
            $recordsDisk = config('constants.disks.records');
            $thumbDisk = config('constants.disks.thumbs');
            $recordAvatar = $record->record_avatar;

            if($recordAvatar !== $defaultAvatar) {
                Storage::disk('public')->deleteDirectory("$recordsDisk/$record->slug");
                Storage::disk('public')->deleteDirectory("$thumbDisk/$recordsDisk/$record->slug");
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function timeline(): BelongsTo
    {
        return $this->belongsTo(Timelines::class, 'timeline_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(TimelineImages::class, 'record_id', 'id');
    }

    public function audios(): HasMany
    {
        return $this->hasMany(TimelineAudios::class, 'record_id', 'id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(TimelineVideos::class, 'record_id', 'id');
    }
}
