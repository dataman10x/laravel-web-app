<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Testimonials extends Model
{
    use HasFactory, Notifiable, ImageOptimizer;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'testimonials';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'message',
        'name',
        'email',
        'user_id',
        'avatar',
        'is_approved',
        'approved_by'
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
            'is_approved' => 'boolean'
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($testimonial) {
            $thumbDisk = config('constants.disks.thumbs');
            $media = $testimonial->avatar;
            $testimonial->createThumbnail($media, "$thumbDisk");
        });
        
        static::updated(function ($testimonial) {
            $thumbDisk = config('constants.disks.thumbs');
            $media = $testimonial->avatar;
            $testimonial->createThumbnail($media, "$thumbDisk");
        });
        
        static::deleting(function ($testimonial) {
            $defaultAvatar = config('constants.default_images_paths.avatar');
            $disk = config('constants.disks.guests');
            $thumbDisk = config('constants.disks.thumbs');
            $userAvatar = $testimonial->avatar;

            if($userAvatar !== $defaultAvatar) {
                Storage::disk('public')->delete("$userAvatar");
                Storage::disk('public')->delete("$thumbDisk/$userAvatar");
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
