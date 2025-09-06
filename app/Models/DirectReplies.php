<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DirectReplies extends Model
{
    use ImageOptimizer;
    // public $incrementing = false;
    // protected $keyType = 'string';

    protected $table = 'direct_replies';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'message_id',
        'message',
        'images',
        'images_orig',
        'files',
        'files_orig',
        'owner_id',
        'read_at',
        'start_at',
        'end_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    // protected $hidden = [
    //     'id',
    // ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'images' => 'json',
            'images_orig' => 'json',
            'files' => 'json',
            'files_orig' => 'json',
            'read_at' => 'datetime',
        ];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function parentMessage(): BelongsTo
    {
        return $this->belongsTo(DirectMessages::class, 'message_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($gallery) {
            $thumbDisk = config('constants.disks.thumbs');
            $extImage = config('constants.file_extensions.image');
            $images = $gallery->images;
            $files = $gallery->files;

            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    $gallery->createThumbnail($media, $thumbDisk);
                }
            }
            
            if(is_array($files)) {
                foreach ($files as $key => $media) {
                    $ext = substr(strrchr($media, '.'), 1);
                    if(in_array($ext, $extImage)) {
                        $gallery->createThumbnail($media, $thumbDisk);
                    }
                }
            }
        });

        static::updated(function ($gallery) {
            $thumbDisk = config('constants.disks.thumbs');
            $extImage = config('constants.file_extensions.image');
            $images = $gallery->images;
            $files = $gallery->files;

            if(is_array($images)) {
                foreach ($images as $media) {
                    $gallery->createThumbnail($media, $thumbDisk);
                }
            }
            
            if(is_array($files)) {
                foreach ($files as $media) {
                    $ext = substr(strrchr($media, '.'), 1);
                    if(in_array($ext, $extImage)) {
                        $gallery->createThumbnail($media, $thumbDisk);
                    }
                }
            }
        });
        
        static::deleted(function ($gallery) {
            $thumbDisk = config('constants.disks.thumbs');
            $extImage = config('constants.file_extensions.image');
            $images = $gallery->images;
            $files = $gallery->files;

            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    Storage::disk('public')->delete($media);
                    Storage::disk('public')->delete("$thumbDisk/$media");
                }
            }
            if(is_array($files)) {
                foreach ($files as $key => $file) {
                    Storage::disk('public')->delete($file);
                    if(in_array($file, $extImage)) {
                        Storage::disk('public')->delete("$thumbDisk/$file");
                    }
                }
            }
        });
    }
}
