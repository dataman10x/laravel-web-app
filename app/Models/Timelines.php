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

class Timelines extends Model implements Viewable
{
    use ImageOptimizer, InteractsWithViews;

    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'timelines';
    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'slug',
        'label',
        'summary',
        'timeline_avatar',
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
            'order_number' => 'integer'
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($timeline) {            
            // create avatar thumb
            $thumbDisk = config('constants.disks.thumbs');
            $media = $timeline->timeline_avatar;

            $defaultAvatar = config('constants.default_images_paths.timeline_avatar');
            if($media !== $defaultAvatar) {
                $timeline->createThumbnail($media, "$thumbDisk");
            }
        });

        static::updated(function ($timeline) {            
            // update avatar thumb
            $thumbDisk = config('constants.disks.thumbs');
            $media = $timeline->timeline_avatar;

            $defaultAvatar = config('constants.default_images_paths.timeline_avatar');
            if($media !== $defaultAvatar) {
                $timeline->createThumbnail($media, "$thumbDisk");
            }
        });
        
        static::deleting(function ($timeline) {
            // cleanup all relations
            $thumbDisk = config('constants.disks.thumbs');
            $recordsDisk = config('constants.disks.records');
            $defaultAvatar = config('constants.default_images_paths.record_avatar');

            $records = $timeline->records;
            if(count($records??[]) > 0) {
                foreach ($records as $key => $record) {
                    if($record->record_avatar !== $defaultAvatar) {
                        Storage::disk('public')->deleteDirectory("$recordsDisk/$record->slug");
                        Storage::disk('public')->deleteDirectory("$thumbDisk/$recordsDisk/$record->slug");
                    }
                }
            }
        });
        
        static::deleted(function ($timeline) {
            $defaultAvatar = config('constants.default_images_paths.timeline_avatar');
            $timelinesDisk = config('constants.disks.timelines');
            $thumbDisk = config('constants.disks.thumbs');
            $timelineAvatar = $timeline->timeline_avatar;

            if($timelineAvatar !== $defaultAvatar) {
                Storage::disk('public')->deleteDirectory("$timelinesDisk/$timeline->slug");
                Storage::disk('public')->deleteDirectory("$thumbDisk/$timelinesDisk/$timeline->slug");
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function records(): HasMany
    {
        return $this->hasMany(TimelineRecords::class, 'timeline_id', 'id');
    }
}
