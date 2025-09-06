<?php

namespace App\Models;

use App\Traits\ImageOptimizer;
use App\Traits\SmartViews;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Support\Str;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class Profiles extends Model implements Viewable
{
    use HasFactory, Notifiable, ImageOptimizer, InteractsWithViews, SmartViews;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'profiles';
    protected $removeViewsOnDelete = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'tagline',
        'about',
        'phone',
        'address',
        'photos',
        'type',
        'ban_users',
        'facebook_social',
        'whatsapp_social',
        'x_social',
        'youtube_social',
        'website_social'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    // protected $hidden = [
    //     'password',
    // ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ban_users' => 'json',
            'photos' => 'json'
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($profile) {
            $newAbout = $profile->removeOnlyHrefFromEditorImages($profile->about);
            $newAbout = $profile->formatEditorData($newAbout);
            $profile->about = $newAbout;
        });
        
        static::created(function ($profile) {
            $thumbDisk = config('constants.disks.thumbs');
            $images = $profile->photos;
            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    $profile->createThumbnail($media, "$thumbDisk");
                }
            }
        });

        static::updating(function ($profile) {
            $newAbout = $profile->removeOnlyHrefFromEditorImages($profile->about);
            $newAbout = $profile->formatEditorData($newAbout);
            $profile->about = $newAbout;
        });
        
        static::updated(function ($profile) {
            $thumbDisk = config('constants.disks.thumbs');
            $images = $profile->photos;

            if(is_array($images)) {
                foreach ($images as $key => $media) {
                    $profile->createThumbnail($media, "$thumbDisk");
                }
            }
        });

        static::deleting(function ($profile) {
            $diskProfile = config('constants.disks.profile');
            $diskAbout = config('constants.disks.about');
            $thumbDisk = config('constants.disks.thumbs');
            $user = $profile->user;
            Storage::disk('public')->deleteDirectory("$diskProfile/$user->username");
            Storage::disk('public')->deleteDirectory("$diskAbout/$user->username");
            Storage::disk('public')->deleteDirectory("$thumbDisk/$diskProfile/$user->username");
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id');
    }
}
